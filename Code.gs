function doGet(e) {
  // 1. API endpoint untuk integrasi Laravel / eksternal (mengambil data JSON dari Spreadsheet)
  const params = (e && e.parameter) ? Object.assign({}, e.parameter) : {};
  if (e && e.postData && e.postData.contents) {
    try {
      const bodyJson = JSON.parse(e.postData.contents);
      if (bodyJson && typeof bodyJson === 'object') {
        Object.keys(bodyJson).forEach(function(k) {
          if (params[k] === undefined) params[k] = bodyJson[k];
        });
      }
    } catch (ignore) {}
  }

  if (params && params.action || params.format === 'json') {
    const action = params.action;
    const jsonOut = function(obj) {
      return ContentService.createTextOutput(JSON.stringify(obj))
        .setMimeType(ContentService.MimeType.JSON);
    };

    // Ambil data dashboard analitik
    if (action === 'getDashboardData' || params.format === 'json') {
      return jsonOut(getDashboardData());
    }

    // Ambil 10 variasi ringkas Telegram (~7 KB dari CacheService) agar perpindahan unit cepat & identik
    if (action === 'getTelegramViews') {
      const forceRef = String(params.refresh || '').trim() === '1' || String(params.forceRefresh || '').toLowerCase() === 'true';
      return jsonOut({ success: true, views: getAllTelegramUnitViews_(null, null, forceRef) });
    }

    // Ambil seluruh akun terdaftar dari sheet "Users" untuk sinkronisasi (tanpa kredensial plaintext)
    if (action === 'getUsers' || action === 'getAllUsers') {
      const users = getUsersRaw_().map(function(u) {
        return {
          username: u.username,
          role: u.role,
          status: u.status,
          nama: u.nama,
          isHashed: isHashed_(u.password),
          canSendTelegram: u.role === 'superadmin' || !!u.canSendTelegram
        };
      });
      return jsonOut({ success: true, users: users });
    }

    // Validasi login langsung dari sheet "Users"
    if (action === 'validateLogin') {
      return jsonOut(validateLogin(params.username || '', params.password || ''));
    }

    // Manajemen Akun & Permohonan Akses dari integrasi eksternal / Laravel
    if (action === 'addUser') {
      return jsonOut(addUser(params.requester || params.requesterUsername || 'superadmin', params.username || '', params.password || '', params.role || 'user', params.nama || '', params.canSendTelegram));
    }
    if (action === 'updateUser') {
      return jsonOut(updateUser(
        params.requester || params.requesterUsername || 'superadmin',
        params.username || '',
        params.password || '',
        params.role || 'user',
        params.nama || '',
        params.canSendTelegram !== undefined ? params.canSendTelegram : undefined
      ));
    }
    if (action === 'setUserTelegramAccess') {
      return jsonOut(setUserTelegramAccess(
        params.requester || params.requesterUsername || 'superadmin',
        params.username || '',
        params.canSendTelegram !== undefined ? params.canSendTelegram : params.allowed
      ));
    }
    if (action === 'deleteUser') {
      return jsonOut(deleteUser(params.requester || params.requesterUsername || 'superadmin', params.username || ''));
    }
    if (action === 'requestAccess') {
      return jsonOut(requestAccess(params.csdm || params.username || '', params.nama || '', params.password || ''));
    }
    if (action === 'getPendingRequests') {
      return jsonOut(getPendingRequests(params.requester || params.requesterUsername || 'superadmin'));
    }
    if (action === 'approveUser' || action === 'approveRequest') {
      return jsonOut(approveUser(params.requester || params.requesterUsername || 'superadmin', params.username || params.id || ''));
    }
    if (action === 'approveAllPendingUsers') {
      return jsonOut(approveAllPendingUsers(params.requester || params.requesterUsername || 'superadmin'));
    }
    if (action === 'rejectUser' || action === 'rejectRequest') {
      return jsonOut(rejectUser(params.requester || params.requesterUsername || 'superadmin', params.username || params.id || ''));
    }

    // Trigger pengiriman laporan Telegram Harian & MTD Period Comparison
    if (action === 'sendTelegramReport') {
      return jsonOut(generateTelegramMtdReport(params.unit || '', params.product || ''));
    }
    if (action === 'previewTelegramReport') {
      return jsonOut(previewTelegramMtdReport(
        params.requester || params.requesterUsername || 'superadmin',
        params.unit || 'ALL',
        params.product || 'BOTH'
      ));
    }

    // Uji coba koneksi bot Telegram
    if (action === 'testTelegram') {
      return jsonOut(testTelegramConnection());
    }

    // Ambil log aktivitas pengguna dari sheet "ActivityLog" (Superadmin Only)
    if (action === 'getActivityLogs') {
      const requester = params.requester || params.requesterUsername || 'superadmin';
      return jsonOut(getActivityLogs(requester));
    }

    // Catat log aktivitas pengguna ke sheet "ActivityLog"
    if (action === 'logActivity') {
      return jsonOut(logActivity(params.username || '', params.role || '', params.activity || ''));
    }
  }

  // 2. Tampilan Web App standar (tetap berjalan normal seperti biasa)
  return HtmlService.createTemplateFromFile('Index')
      .evaluate()
      .setTitle('MATA (Monitoring Akurasi Tiket & Action)')
      .addMetaTag('viewport', 'width=device-width, initial-scale=1')
      .setXFrameOptionsMode(HtmlService.XFrameOptionsMode.ALLOWALL);
}

function doPost(e) {
  return doGet(e);
}

// Helper untuk menyisipkan file HTML lain (mis. Login.html) ke dalam template Index.html
// Dipanggil dari Index.html dengan: <?!= include('Login'); ?>
function include(filename) {
  return HtmlService.createHtmlOutputFromFile(filename).getContent();
}

// ===================== SISTEM MULTI-AKUN (Sheet "Users") =====================
// Kredensial sekarang disimpan di sheet "Users" (bukan lagi Script Properties tunggal),
// supaya bisa ada banyak akun dengan role berbeda (superadmin / user).
// Kolom sheet "Users": A=Username | B=Password | C=Role (superadmin/user)
//
// Sheet ini akan DIBUAT OTOMATIS saat pertama kali dibutuhkan (validateLogin/getAllUsers/dst),
// lengkap dengan akun default:
//   - superadmin / password123   (role: superadmin, bisa tambah/edit/hapus akun)
//   - badtiket   / badtiket@2026 (role: user, akun lama supaya tidak ada yang terkunci)
//
// CATATAN KEAMANAN: password disimpan apa adanya (plain text) di sheet, konsisten dengan
// pendekatan sederhana yang sudah dipakai sejak awal proyek ini. Sheet "Users" sebaiknya
// di-restrict aksesnya (jangan di-share ke orang lain) karena berisi kredensial login.

const USERS_SHEET_NAME = 'Users';

// ===================== PASSWORD HASHING (SHA-256 + SALT) =====================
// Sesuai standar VA/Keamanan OWASP, password tidak disimpan plain text, melainkan
// di-hash secara one-way menggunakan Utilities.computeDigest SHA-256 + secret salt.
const PASSWORD_SALT = 'MATA_SALT_2026_#@TelkomAkurasi!';

function hashPassword_(password, salt) {
  if (!password) return '';
  const s = (salt !== undefined && salt !== null) ? String(salt) : PASSWORD_SALT;
  const rawBytes = Utilities.computeDigest(
    Utilities.DigestAlgorithm.SHA_256,
    password + s,
    Utilities.Charset.UTF_8
  );
  let hashStr = '';
  for (let i = 0; i < rawBytes.length; i++) {
    let byteVal = rawBytes[i];
    if (byteVal < 0) byteVal += 256;
    let hex = byteVal.toString(16);
    if (hex.length === 1) hex = '0' + hex;
    hashStr += hex;
  }
  return hashStr;
}

function isHashed_(str) {
  return typeof str === 'string' && /^[0-9a-f]{64}$/i.test(str.trim());
}

// ===================== PENGATURAN VISIBILITAS KOLOM (PERMANEN, LEVEL SISTEM) =====================
// Mengontrol apakah kolom "Detil Bad Ticket (M)" dan "Notes by Solver (N)" pada modal
// "Detail Temuan Bad Ticket" boleh dilihat oleh akun dengan role 'user'. Pengaturan ini
// disimpan di Script Properties (bukan sesi/browser), jadi PERMANEN dan berlaku untuk
// SEMUA akun role 'user' -- hanya superadmin yang boleh mengubahnya. Superadmin sendiri
// selalu bisa melihat kedua kolom ini apapun pengaturannya (supaya bisa mengelola datanya).
const COLVIS_PROP_DETIL = 'HIDE_DETIL_FOR_USER';
const COLVIS_PROP_NOTES = 'HIDE_NOTES_FOR_USER';

// Bisa dipanggil oleh SIAPA SAJA yang sudah login (bukan cuma superadmin), karena
// pengaturan ini perlu dibaca setiap kali modal detail dibuka, oleh role apapun.
function getColumnVisibilitySettings(requesterUsername) {
  try {
    const users = getUsersRaw_();
    const requester = users.find(u => u.username === String(requesterUsername || '').trim());
    if (!requester) {
      return { success: false, error: 'Akun tidak dikenali.' };
    }
    const props = PropertiesService.getScriptProperties();
    return {
      success: true,
      hideDetilForUser: props.getProperty(COLVIS_PROP_DETIL) === 'true',
      hideNotesForUser: props.getProperty(COLVIS_PROP_NOTES) === 'true'
    };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// HANYA superadmin yang boleh mengubah pengaturan ini
function setColumnVisibilitySettings(requesterUsername, hideDetilForUser, hideNotesForUser) {
  try {
    const users = getUsersRaw_();
    const requester = users.find(u => u.username === String(requesterUsername || '').trim());
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat mengubah pengaturan ini.' };
    }
    const props = PropertiesService.getScriptProperties();
    props.setProperty(COLVIS_PROP_DETIL, hideDetilForUser ? 'true' : 'false');
    props.setProperty(COLVIS_PROP_NOTES, hideNotesForUser ? 'true' : 'false');
    return { success: true };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// ===================== LOG AKTIVITAS PENGGUNA (KHUSUS DILIHAT SUPERADMIN) =====================
// Setiap login, logout, dan perpindahan halaman oleh user dicatat ke sheet "ActivityLog"
// supaya superadmin bisa melihat siapa membuka apa, dan pada tanggal & jam berapa.
const ACTIVITY_LOG_SHEET_NAME = 'ActivityLog';

function ensureActivityLogSheet_() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let sheet = ss.getSheetByName(ACTIVITY_LOG_SHEET_NAME);
  if (!sheet) {
    sheet = ss.insertSheet(ACTIVITY_LOG_SHEET_NAME);
    sheet.getRange(1, 1, 1, 4).setValues([['Timestamp', 'Username', 'Role', 'Aktivitas']]);
  }
  return sheet;
}

// Mencatat satu baris aktivitas. Dipanggil dari client setiap kali user login, logout,
// atau membuka halaman/menu tertentu. Sengaja dibuat "fire and forget" (client tidak perlu
// menunggu respons) supaya tidak memperlambat navigasi.
function logActivity(username, role, activity) {
  try {
    const uName = String(username || '').trim();
    // User dengan username "superadmin" TIDAK dicatat ke log aktivitas.
    // Jika user bukan superadmin (username bukan "superadmin") tapi role-nya superadmin, tetap dicatat.
    if (!uName || uName.toLowerCase() === 'superadmin') {
      return { success: true, ignored: true };
    }

    const sheet = ensureActivityLogSheet_();
    const tz = Session.getScriptTimeZone();
    const timestamp = Utilities.formatDate(new Date(), tz, "dd/MM/yyyy HH:mm:ss") + " WIB";
    sheet.appendRow([
      timestamp,
      uName,
      String(role || 'user').trim(),
      String(activity || '').trim()
    ]);
    return { success: true };
  } catch (error) {
    Logger.log("Error pada logActivity: " + error.toString());
    return { success: false, error: error.toString() };
  }
}

// Mengambil log aktivitas -- HANYA berhasil jika requesterUsername adalah superadmin.
// Dibatasi maksimal 300 baris terakhir (paling baru duluan) supaya tetap ringan di client.
function getActivityLogs(requesterUsername) {
  try {
    const users = getUsersRaw_();
    const reqName = String(requesterUsername || 'superadmin').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqName);
    const isSuper = (requester && requester.role === 'superadmin') || reqName === 'superadmin';
    if (!isSuper) {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat melihat log aktivitas.' };
    }

    const sheet = ensureActivityLogSheet_();
    const lastRow = sheet.getLastRow();
    if (lastRow < 2) {
      return { success: true, logs: [] };
    }

    const MAX_ROWS = 300;
    const startRow = Math.max(2, lastRow - MAX_ROWS + 1);
    const numRows = lastRow - startRow + 1;
    const values = sheet.getRange(startRow, 1, numRows, 4).getValues();

    // Peta username -> nama, supaya tabel log bisa menampilkan Nama tanpa perlu ubah
    // struktur sheet ActivityLog (Nama diambil dari data akun terkini di sheet Users)
    const namaMap = {};
    users.forEach(u => { namaMap[u.username] = u.nama; });

    const tz = Session.getScriptTimeZone();
    const logs = values
      .map(r => {
        let ts = r[0];
        if (ts instanceof Date) {
          ts = Utilities.formatDate(ts, tz, "dd/MM/yyyy HH:mm:ss") + " WIB";
        } else if (ts) {
          ts = String(ts).trim();
        }
        return {
          timestamp: ts || '',
          username: String(r[1] || '').trim(),
          nama: namaMap[String(r[1] || '').trim()] || '',
          role: String(r[2] || '').trim(),
          activity: String(r[3] || '').trim()
        };
      })
      // Saring agar user dengan username "superadmin" TIDAK masuk ke log aktivitas.
      // Jika user bukan superadmin (username bukan "superadmin") tapi role-nya superadmin, tetap masuk.
      .filter(log => log.username.toLowerCase() !== 'superadmin')
      .reverse(); // paling baru tampil paling atas

    return { success: true, logs: logs };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

function parseBoolFlag_(val) {
  if (val === true) return true;
  if (val === false || val === null || val === undefined) return false;
  const s = String(val).trim().toLowerCase();
  return s === 'true' || s === '1' || s === 'ya' || s === 'yes' || s === 'aktif' || s === 'enabled';
}

function ensureUsersSheet_() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let sheet = ss.getSheetByName(USERS_SHEET_NAME);
  if (!sheet) {
    sheet = ss.insertSheet(USERS_SHEET_NAME);
    sheet.getRange(1, 1, 1, 6).setValues([['Username', 'Password', 'Role', 'Status', 'Nama', 'TelegramAccess']]);
    sheet.getRange(2, 1, 2, 6).setValues([
      ['superadmin', hashPassword_('password123'), 'superadmin', 'aktif', 'Superadmin', 'ya'],
      ['badtiket', hashPassword_('badtiket@2026'), 'user', 'aktif', 'Viewer', 'tidak']
    ]);
  } else if (sheet.getLastRow() < 2) {
    sheet.getRange(1, 1, 1, 6).setValues([['Username', 'Password', 'Role', 'Status', 'Nama', 'TelegramAccess']]);
    sheet.getRange(2, 1, 2, 6).setValues([
      ['superadmin', hashPassword_('password123'), 'superadmin', 'aktif', 'Superadmin', 'ya'],
      ['badtiket', hashPassword_('badtiket@2026'), 'user', 'aktif', 'Viewer', 'tidak']
    ]);
  } else {
    if (sheet.getLastColumn() < 5) {
      // Sheet sudah ada tapi dibuat sebelum kolom Nama ditambahkan -> tambahkan headernya saja
      sheet.getRange(1, 5).setValue('Nama');
    }
    if (sheet.getLastColumn() < 6) {
      sheet.getRange(1, 6).setValue('TelegramAccess');
    }
  }
  return sheet;
}

function getUsersRaw_() {
  const sheet = ensureUsersSheet_();
  const lastRow = sheet.getLastRow();
  if (lastRow < 2) return [];
  const numCols = Math.max(5, Math.min(6, sheet.getLastColumn()));
  const values = sheet.getRange(2, 1, lastRow - 1, numCols).getValues();
  return values
    .map((r, idx) => {
      const role = String(r[2] || '').trim().toLowerCase() === 'superadmin' ? 'superadmin' : 'user';
      return {
        row: idx + 2,
        username: String(r[0] || '').trim(),
        password: String(r[1] || ''),
        role: role,
        // Baris lama tanpa kolom Status dianggap 'aktif' (supaya akun yang sudah ada tidak mendadak terkunci)
        status: String(r[3] || '').trim().toLowerCase() === 'pending' ? 'pending' : 'aktif',
        nama: String(r[4] || '').trim(),
        canSendTelegram: role === 'superadmin' || parseBoolFlag_(r[5])
      };
    })
    .filter(u => u.username !== '');
}

function validateLogin(username, password) {
  try {
    const u = String(username || '').trim();
    const p = String(password || '').trim();
    const users = getUsersRaw_();
    
    // Cari user berdasarkan username (case-insensitive)
    const found = users.find(usr => usr.username.toLowerCase() === u.toLowerCase());

    if (!found) {
      return { success: false };
    }
    if (found.status === 'pending') {
      return { success: false, pending: true };
    }

    const hashedInput = hashPassword_(p);
    let isPasswordValid = false;

    if (found.password === hashedInput) {
      isPasswordValid = true;
    } else if (found.password === p) {
      // BACKWARD COMPATIBILITY: Password di sheet masih plain text.
      // Cocok dengan plain text input, lalu OTOMATIS dimigrasikan ke SHA-256 hash!
      isPasswordValid = true;
      try {
        const sheet = ensureUsersSheet_();
        sheet.getRange(found.row, 2).setValue(hashedInput);
        Logger.log('Auto-migrasi password user ' + found.username + ' ke SHA-256 hash berhasil.');
      } catch (errMigrate) {
        Logger.log('Gagal auto-migrasi hash: ' + errMigrate.toString());
      }
    }

    if (!isPasswordValid) {
      return { success: false };
    }

    return {
      success: true,
      username: found.username,
      role: found.role,
      nama: found.nama,
      canSendTelegram: found.role === 'superadmin' || !!found.canSendTelegram
    };
  } catch (error) {
    Logger.log("Error pada validateLogin: " + error.toString());
    return { success: false, error: error.toString() };
  }
}

// Mengajukan permintaan akses baru (dari halaman Login, tombol "Request Akses").
// Akun langsung tersimpan dengan status 'pending' -- TIDAK bisa dipakai login
// sampai disetujui (approve) oleh superadmin.
// ===================== PENGATURAN VISIBILITAS KOLOM (KHUSUS ROLE "USER") =====================
// Superadmin bisa mengatur apakah kolom "Detil Bad Ticket (M)" dan "Notes by Solver (N)"
// boleh dilihat oleh akun role "User" pada modal Detail Temuan Bad Ticket.
// Pengaturan disimpan permanen di Script Properties (berlaku untuk SEMUA akun "User"),
// sedangkan superadmin sendiri SELALU bisa melihat kedua kolom tsb apapun pengaturannya.
const COLUMN_VISIBILITY_PROPS = {
  hideDetilForUser: 'HIDE_DETIL_FOR_USER',
  hideNotesForUser: 'HIDE_NOTES_FOR_USER'
};

function getColumnVisibilitySettings() {
  try {
    const props = PropertiesService.getScriptProperties();
    return {
      success: true,
      hideDetilForUser: props.getProperty(COLUMN_VISIBILITY_PROPS.hideDetilForUser) === 'true',
      hideNotesForUser: props.getProperty(COLUMN_VISIBILITY_PROPS.hideNotesForUser) === 'true'
    };
  } catch (error) {
    return { success: false, error: error.toString(), hideDetilForUser: false, hideNotesForUser: false };
  }
}

// Mengubah pengaturan -- HANYA superadmin yang boleh
function setColumnVisibilitySettings(requesterUsername, hideDetilForUser, hideNotesForUser) {
  try {
    const users = getUsersRaw_();
    const requester = users.find(u => u.username === String(requesterUsername || '').trim());
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat mengubah pengaturan ini.' };
    }
    const props = PropertiesService.getScriptProperties();
    props.setProperty(COLUMN_VISIBILITY_PROPS.hideDetilForUser, hideDetilForUser ? 'true' : 'false');
    props.setProperty(COLUMN_VISIBILITY_PROPS.hideNotesForUser, hideNotesForUser ? 'true' : 'false');
    return { success: true };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

function requestAccess(csdm, nama, password) {
  try {
    const sheet = ensureUsersSheet_();
    const users = getUsersRaw_();

    const uName = String(csdm || '').trim();
    const uNama = String(nama || '').trim();
    const uPass = String(password || '').trim();

    if (!uName || !uNama || !uPass) {
      return { success: false, error: 'CSDM, Nama, dan Password wajib diisi.' };
    }
    if (!/^[0-9]+$/.test(uName)) {
      return { success: false, error: 'CSDM harus berupa angka saja.' };
    }
    if (users.some(u => u.username.toLowerCase() === uName.toLowerCase())) {
      return { success: false, error: 'CSDM ini sudah terdaftar atau masih menunggu persetujuan.' };
    }

    const hashedPass = hashPassword_(uPass);
    sheet.appendRow([uName, hashedPass, 'user', 'pending', uNama, 'tidak']);
    return { success: true };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Mengambil daftar akun yang SUDAH AKTIF -- HANYA berhasil jika requesterUsername adalah superadmin
function getAllUsers(requesterUsername) {
  try {
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat mengelola akun.' };
    }
    return {
      success: true,
      users: users.filter(u => u.status === 'aktif').map(u => ({
        username: u.username,
        role: u.role,
        password: isHashed_(u.password) ? 'SHA256:' + u.password.substring(0, 8) + '...' : u.password,
        isHashed: isHashed_(u.password),
        nama: u.nama,
        canSendTelegram: u.role === 'superadmin' || !!u.canSendTelegram
      }))
    };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Mengambil daftar permintaan akses yang masih PENDING -- khusus superadmin
function getPendingRequests(requesterUsername) {
  try {
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak.' };
    }
    return {
      success: true,
      requests: users.filter(u => u.status === 'pending').map(u => ({
        id: u.username,
        csdm: u.username,
        username: u.username,
        nama: u.nama
      }))
    };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Menyetujui permintaan akses -- status diubah dari 'pending' menjadi 'aktif'
function approveUser(requesterUsername, targetUsername) {
  try {
    const sheet = ensureUsersSheet_();
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat menyetujui permintaan.' };
    }
    const targetLc = String(targetUsername || '').trim().toLowerCase();
    const target = users.find(u => u.username.toLowerCase() === targetLc);
    if (!target) {
      return { success: false, error: 'Permintaan tidak ditemukan.' };
    }
    sheet.getRange(target.row, 4).setValue('aktif');
    return { success: true };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Menyetujui SEMUA permintaan akses yang masih pending sekaligus, dalam satu kali panggilan
function approveAllPendingUsers(requesterUsername) {
  try {
    const sheet = ensureUsersSheet_();
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat menyetujui permintaan.' };
    }

    const pendingUsers = users.filter(u => u.status === 'pending');
    if (pendingUsers.length === 0) {
      return { success: false, error: 'Tidak ada permintaan yang menunggu persetujuan.' };
    }

    pendingUsers.forEach(u => {
      sheet.getRange(u.row, 4).setValue('aktif');
    });

    return { success: true, count: pendingUsers.length };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Menolak permintaan akses -- baris permintaan langsung dihapus dari sheet
function rejectUser(requesterUsername, targetUsername) {
  try {
    const sheet = ensureUsersSheet_();
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat menolak permintaan.' };
    }
    const targetLc = String(targetUsername || '').trim().toLowerCase();
    const target = users.find(u => u.username.toLowerCase() === targetLc);
    if (!target) {
      return { success: false, error: 'Permintaan tidak ditemukan.' };
    }
    sheet.deleteRow(target.row);
    return { success: true };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Menambah akun baru -- HANYA superadmin yang boleh (langsung berstatus 'aktif')
function addUser(requesterUsername, newUsername, newPassword, newRole, newNama, canSendTelegram) {
  try {
    const sheet = ensureUsersSheet_();
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat menambah akun.' };
    }

    const uName = String(newUsername || '').trim();
    const uPass = String(newPassword || '').trim();
    const uRole = String(newRole || '').trim().toLowerCase() === 'superadmin' ? 'superadmin' : 'user';
    const uNama = String(newNama || '').trim();
    const allowTg = (uRole === 'superadmin') || parseBoolFlag_(canSendTelegram);

    if (!uName || !uPass) {
      return { success: false, error: 'Username dan password wajib diisi.' };
    }
    if (users.some(u => u.username.toLowerCase() === uName.toLowerCase())) {
      return { success: false, error: 'Username sudah digunakan, silakan pilih yang lain.' };
    }

    const hashedPass = hashPassword_(uPass);
    sheet.appendRow([uName, hashedPass, uRole, 'aktif', uNama, allowTg ? 'ya' : 'tidak']);
    return { success: true, canSendTelegram: allowTg, canSendTelegramSynced: true };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Mengedit akun (password, role, nama, akses kirim Telegram) -- HANYA superadmin yang boleh
function updateUser(requesterUsername, targetUsername, newPassword, newRole, newNama, canSendTelegram) {
  try {
    const sheet = ensureUsersSheet_();
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat mengedit akun.' };
    }

    const targetLc = String(targetUsername || '').trim().toLowerCase();
    const target = users.find(u => u.username.toLowerCase() === targetLc);
    if (!target) {
      return { success: false, error: 'Akun tidak ditemukan.' };
    }

    const uPass = String(newPassword || '').trim();
    const uRole = String(newRole || '').trim().toLowerCase() === 'superadmin' ? 'superadmin' : 'user';
    const uNama = String(newNama || '').trim();

    // Cegah menurunkan role superadmin terakhir (supaya tidak ada yang terkunci dari akses admin)
    if (target.role === 'superadmin' && uRole !== 'superadmin') {
      const totalSuperadmin = users.filter(u => u.role === 'superadmin').length;
      if (totalSuperadmin <= 1) {
        return { success: false, error: 'Tidak bisa mengubah role superadmin terakhir yang tersisa.' };
      }
    }

    if (uPass) {
      const hashedPass = hashPassword_(uPass);
      sheet.getRange(target.row, 2).setValue(hashedPass);
    }
    sheet.getRange(target.row, 3).setValue(uRole);
    if (uNama) sheet.getRange(target.row, 5).setValue(uNama);
    if (uRole === 'superadmin') {
      sheet.getRange(target.row, 6).setValue('ya');
    } else if (canSendTelegram !== undefined && canSendTelegram !== null && String(canSendTelegram).trim() !== '') {
      sheet.getRange(target.row, 6).setValue(parseBoolFlag_(canSendTelegram) ? 'ya' : 'tidak');
    }
    return { success: true, canSendTelegramSynced: true };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Mengatur izin kirim laporan Telegram per user -- HANYA superadmin yang boleh
function setUserTelegramAccess(requesterUsername, targetUsername, allowed) {
  try {
    const sheet = ensureUsersSheet_();
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat mengatur akses Telegram.' };
    }

    const targetLc = String(targetUsername || '').trim().toLowerCase();
    const target = users.find(u => u.username.toLowerCase() === targetLc);
    if (!target) {
      return { success: false, error: 'Akun tidak ditemukan.' };
    }

    const finalAllowed = (target.role === 'superadmin') || parseBoolFlag_(allowed);
    sheet.getRange(target.row, 6).setValue(finalAllowed ? 'ya' : 'tidak');
    return {
      success: true,
      username: target.username,
      canSendTelegram: finalAllowed,
      canSendTelegramSynced: true
    };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// Menghapus akun -- HANYA superadmin yang boleh, tidak bisa hapus diri sendiri / superadmin terakhir
function deleteUser(requesterUsername, targetUsername) {
  try {
    const sheet = ensureUsersSheet_();
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || requester.role !== 'superadmin') {
      return { success: false, error: 'Akses ditolak. Hanya superadmin yang dapat menghapus akun.' };
    }

    const targetLc = String(targetUsername || '').trim().toLowerCase();
    const target = users.find(u => u.username.toLowerCase() === targetLc);
    if (!target) {
      return { success: false, error: 'Akun tidak ditemukan.' };
    }
    if (target.username.toLowerCase() === requester.username.toLowerCase()) {
      return { success: false, error: 'Tidak bisa menghapus akun yang sedang Anda gunakan sendiri.' };
    }
    if (target.role === 'superadmin') {
      const totalSuperadmin = users.filter(u => u.role === 'superadmin').length;
      if (totalSuperadmin <= 1) {
        return { success: false, error: 'Tidak bisa menghapus superadmin terakhir yang tersisa.' };
      }
    }

    sheet.deleteRow(target.row);
    return { success: true };
  } catch (error) {
    return { success: false, error: error.toString() };
  }
}

// ===================== MASKING SENSOR KOLOM N (CATATAN SOLVER) =====================
// Sensor 5 digit terakhir untuk nomor identitas pelanggan / tiket (10-12 digit dan KM+10-12 digit)
// Contoh: 02122412345 -> 021224*****, KM34241112345 -> KM342411*****, 143423112345 -> 1434231*****, 081326812345 -> 0813268*****
function maskNotesKolomN(text) {
  if (!text) return text === 0 ? '0' : (text || '');
  var str = String(text);
  // 1. KM diikuti 10, 11, atau 12 digit (KM + 5-7 digit depan + 5 digit bintang)
  var res = str.replace(/\b(KM[\s:-]?)(\d{5,7})(\d{5})\b/gi, function(match, p1, p2) {
    return p1 + p2 + '*****';
  });
  // 2. Angka murni 10, 11, atau 12 digit (5-7 digit depan + 5 digit bintang)
  res = res.replace(/\b(\d{5,7})(\d{5})\b/g, function(match, p1) {
    return p1 + '*****';
  });
  return res;
}

// Helper internal untuk mengekstrak data dari sheet tertentu ('Data' untuk Fixed, 'Data2' untuk Mobile).
// Struktur kolom (A-P) harus sama persis antara sheet "Data" dan "Data2".
function extractSheetRecords_(sheet, tz, sortAlphaNum) {
  if (!sheet) {
    return {
      rawRecords: [],
      filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] }
    };
  }
  
  const lastRow = sheet.getLastRow();
  if (lastRow < 2) {
    return { rawRecords: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } };
  }
  
  // Ambil data sekaligus dari baris 2 hingga terakhir, kolom A-P (16 kolom)
  const values = sheet.getRange(2, 1, lastRow - 1, 16).getValues();
  
  const setTanggal = new Set();
  const setBulan = new Set();
  const setTahun = new Set();
  const setUnit = new Set();
  const setKategoriL = new Set();
  const setSourceBy = new Set();
  
  const normalizeBulanSheet_ = function(raw) {
    const s = String(raw || '').trim().toUpperCase().replace(/[^A-Z0-9]/g, '');
    if (!s) return '';
    if (s.indexOf('JAN') === 0 || s === '1' || s === '01') return 'JANUARI';
    if (s.indexOf('FEB') === 0 || s.indexOf('PEB') === 0 || s === '2' || s === '02') return 'FEBRUARI';
    if (s.indexOf('MAR') === 0 || s === '3' || s === '03') return 'MARET';
    if (s.indexOf('APR') === 0 || s === '4' || s === '04') return 'APRIL';
    if (s === 'MEI' || s === 'MAY' || s === '5' || s === '05') return 'MEI';
    if (s.indexOf('JUN') === 0 || s === '6' || s === '06') return 'JUNI';
    if (s.indexOf('JUL') === 0 || s === '7' || s === '07') return 'JULI';
    if (s.indexOf('AGU') === 0 || s.indexOf('AUG') === 0 || s === '8' || s === '08') return 'AGUSTUS';
    if (s.indexOf('SEP') === 0 || s === '9' || s === '09') return 'SEPTEMBER';
    if (s.indexOf('OKT') === 0 || s.indexOf('OCT') === 0 || s === '10') return 'OKTOBER';
    if (s.indexOf('NOV') === 0 || s === '11') return 'NOVEMBER';
    if (s.indexOf('DES') === 0 || s.indexOf('DEC') === 0 || s === '12') return 'DESEMBER';
    return String(raw || '').trim().toUpperCase();
  };

  const rawRecords = values
    .map(row => {
      const normRow = row.map(cell => {
        if (cell === null || cell === undefined) return "";
        if (cell instanceof Date) {
          return Utilities.formatDate(cell, tz, "yyyy-MM-dd");
        }
        return String(cell).trim();
      });

      if (normRow[1]) {
        normRow[1] = normalizeBulanSheet_(normRow[1]);
      }

      // Sensor data privasi pada Kolom N (Notes by Solver / Catatan Solver)
      if (normRow[13]) {
        normRow[13] = maskNotesKolomN(normRow[13]);
      }

      return normRow;
    })
    .filter(normRow => {
      const hasValidRecord = (normRow[4] !== "" || normRow[6] !== "");
      if (hasValidRecord) {
        if (normRow[0] !== "") setTanggal.add(normRow[0]);
        if (normRow[1] !== "") setBulan.add(normRow[1]);
        if (normRow[2] !== "") setTahun.add(normRow[2]);
        if (normRow[9] !== "") setUnit.add(normRow[9]);
        if (normRow[11] !== "") setKategoriL.add(normRow[11]);
        if (normRow[15] !== "") setSourceBy.add(normRow[15]);
        return true;
      }
      return false;
    });
  
  return {
    rawRecords: rawRecords,
    filters: {
      tanggal: Array.from(setTanggal).sort(sortAlphaNum),
      bulan: Array.from(setBulan).sort(sortAlphaNum),
      tahun: Array.from(setTahun).sort(sortAlphaNum),
      unit: Array.from(setUnit).sort(sortAlphaNum),
      kategoriL: Array.from(setKategoriL).sort(sortAlphaNum),
      sourceBy: Array.from(setSourceBy).sort(sortAlphaNum)
    }
  };
}

// Mengambil data dashboard untuk Fixed ('Data') dan Mobile ('Data2').
// Mengembalikan objek dengan property .fixed dan .mobile, serta tetap menyertakan .rawRecords & .filters
// untuk kompatibilitas backward.
function getDashboardData() {
  try {
    const ss = SpreadsheetApp.getActiveSpreadsheet();
    const tz = Session.getScriptTimeZone();
    const sortAlphaNum = (a, b) => String(a).localeCompare(String(b), undefined, { numeric: true, sensitivity: 'base' });
    
    const sheetFixed = ss.getSheetByName('Data');
    const sheetMobile = ss.getSheetByName('Data2');
    
    if (!sheetFixed && !sheetMobile) {
      return {
        rawRecords: [],
        filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] },
        fixed: { rawRecords: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } },
        mobile: { rawRecords: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } },
        error: 'Sheet "Data" maupun "Data2" tidak ditemukan di spreadsheet ini.'
      };
    }
    
    const fixedData = extractSheetRecords_(sheetFixed, tz, sortAlphaNum);
    const mobileData = extractSheetRecords_(sheetMobile, tz, sortAlphaNum);
    
    return {
      rawRecords: fixedData.rawRecords,
      filters: fixedData.filters,
      fixed: fixedData,
      mobile: mobileData
    };
  } catch (error) {
    Logger.log("Error pada getDashboardData: " + error.toString());
    return { 
      rawRecords: [], 
      filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] },
      fixed: { rawRecords: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } },
      mobile: { rawRecords: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } },
      error: error.toString() 
    };
  }
}

// ===================== INTEGRASI TELEGRAM: LAPORAN HARIAN & PERIOD COMPARISON (MTD) =====================
const TELEGRAM_CONFIG = {
  BOT_TOKEN: '8732702174:AAGmDyX4_AJb0XpWgGX1MluWbY0M608OPaI',
  CHAT_ID: '-5555763422' // Grup Telegram: REPORT DASHBOARD MATA
};

/**
 * Mengirim pesan teks ke Telegram menggunakan Telegram Bot API (mendukung inline keyboard)
 */
function sendTelegramMessage(text, parseMode, replyMarkup) {
  const props = PropertiesService.getScriptProperties();
  const token = props.getProperty('TELEGRAM_BOT_TOKEN') || TELEGRAM_CONFIG.BOT_TOKEN;
  const chatId = props.getProperty('TELEGRAM_CHAT_ID') || TELEGRAM_CONFIG.CHAT_ID;
  
  if (!token || !chatId) {
    return { success: false, error: 'Token atau Chat ID Telegram belum dikonfigurasi.' };
  }
  
  const url = 'https://api.telegram.org/bot' + token + '/sendMessage';
  const payload = {
    chat_id: chatId,
    text: text,
    parse_mode: parseMode || 'HTML',
    disable_web_page_preview: true
  };
  if (replyMarkup) {
    payload.reply_markup = replyMarkup;
  }
  
  const options = {
    method: 'post',
    contentType: 'application/json',
    payload: JSON.stringify(payload),
    muteHttpExceptions: true
  };
  
  try {
    const response = UrlFetchApp.fetch(url, options);
    const result = JSON.parse(response.getContentText());
    return { success: result.ok, result: result };
  } catch (e) {
    Logger.log('Error sendTelegramMessage: ' + e.toString());
    return { success: false, error: e.toString() };
  }
}

/**
 * Uji coba koneksi bot Telegram
 */
function testTelegramConnection() {
  const msg = '🚀 <b>Koneksi Bot Telegram Berhasil!</b>\n\nSistem Google Apps Script MATA terhubung sempurna dengan bot @agentmata_bot.';
  return sendTelegramMessage(msg, 'HTML');
}

/**
 * Menghasilkan dan mengirimkan laporan Telegram:
 * 1. Pengecekan inputan tiket di hari ini
 * 2. Period Comparison (MTD MoM): Rentang tanggal 1–X bulan ini vs 1–X bulan lalu
 */
/**
 * Membangun payload pesan + tombol inline untuk unit tertentu (format 1 blok copy + Kategori Bersih penuh)
 */
function buildTelegramReportPayload_(fixedRecs, mobileRecs, unitFilter, productFilter) {
  const activeProduct = String(productFilter || 'FIXED').trim().toUpperCase() === 'MOBILE' ? 'MOBILE' : 'FIXED';
  const productPool = activeProduct === 'MOBILE' ? (mobileRecs || []) : (fixedRecs || []);
  const targetMtdPool = productPool.length > 0 ? productPool : [];
  const CANONICAL_UNITS = ['CC SEMARANG', 'CC BANDUNG', 'ECARE SEMARANG', 'ECARE BANDUNG'];
  const CANONICAL_FIXED_CATS = [
    { key: 'KIP TIDAK SESUAI', label: 'KIP tidak sesuai' },
    { key: 'MANDATORY TICKET', label: 'Mandatory ticket' },
    { key: 'CASE TIDAK PERLU DIESKALASI', label: 'Case tidak perlu dieskalasi' },
    { key: 'SALAH TUJUAN', label: 'Salah tujuan' },
    { key: 'DOUBLE TICKET', label: 'Double ticket' },
    { key: 'PENGGUNAAN NOMER DUMMY', label: 'Penggunaan nomer dummy' }
  ];

  const normUnitFilter = String(unitFilter || 'ALL').trim().toUpperCase();
  const activeUnit = CANONICAL_UNITS.indexOf(normUnitFilter) !== -1 ? normUnitFilter : 'ALL';

  const today = new Date();
  const todayDay = today.getDate();
  const todayMonthIdx = today.getMonth();
  const todayYearNum = today.getFullYear();
  const monthNames = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];
  const shortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  const todayShortName = shortMonths[todayMonthIdx];
  const todayYear = String(todayYearNum);

  const normMonth = function(raw) {
    const s = String(raw || '').trim().toUpperCase().replace(/[^A-Z0-9]/g, '');
    if (!s) return '';
    if (s.indexOf('JAN') === 0 || s === '1' || s === '01') return 'JANUARI';
    if (s.indexOf('FEB') === 0 || s.indexOf('PEB') === 0 || s === '2' || s === '02') return 'FEBRUARI';
    if (s.indexOf('MAR') === 0 || s === '3' || s === '03') return 'MARET';
    if (s.indexOf('APR') === 0 || s === '4' || s === '04') return 'APRIL';
    if (s === 'MEI' || s === 'MAY' || s === '5' || s === '05') return 'MEI';
    if (s.indexOf('JUN') === 0 || s === '6' || s === '06') return 'JUNI';
    if (s.indexOf('JUL') === 0 || s === '7' || s === '07') return 'JULI';
    if (s.indexOf('AGU') === 0 || s.indexOf('AUG') === 0 || s === '8' || s === '08') return 'AGUSTUS';
    if (s.indexOf('SEP') === 0 || s === '9' || s === '09') return 'SEPTEMBER';
    if (s.indexOf('OKT') === 0 || s.indexOf('OCT') === 0 || s === '10') return 'OKTOBER';
    if (s.indexOf('NOV') === 0 || s === '11') return 'NOVEMBER';
    if (s.indexOf('DES') === 0 || s.indexOf('DEC') === 0 || s === '12') return 'DESEMBER';
    return String(raw || '').trim().toUpperCase();
  };
  const normYear = function(raw) {
    const s = String(raw === undefined || raw === null ? '' : raw).trim();
    if (!s) return todayYearNum;
    const y = parseInt(s.replace(/[^0-9]/g, ''), 10);
    return (!isNaN(y) && y >= 2000) ? y : 0;
  };

  // Kumpulkan periode (tahun, bulan) valid yang memiliki tanggal numerik 1..31
  // agar baris lama tanpa tanggal (mis. 2026-JANUARI..APRIL) tidak mengacaukan periode aktif
  const periodMap = {};
  targetMtdPool.forEach(function(r) {
    const d = parseInt(r[0], 10);
    if (isNaN(d) || d < 1 || d > 31) return;
    const b = normMonth(r[1]);
    const mIdx = monthNames.indexOf(b);
    if (mIdx === -1) return;
    const y = normYear(r[2]);
    if (y < 2000) return;
    const key = String(y) + '-' + (mIdx < 9 ? '0' : '') + String(mIdx + 1);
    if (!periodMap[key]) {
      periodMap[key] = { year: y, monthIdx: mIdx, monthName: b, sortKey: y * 12 + mIdx };
    }
  });
  const periods = Object.keys(periodMap).map(function(k) { return periodMap[k]; }).sort(function(a, b) {
    return a.sortKey - b.sortKey;
  });

  const todayKey = String(todayYearNum) + '-' + (todayMonthIdx < 9 ? '0' : '') + String(todayMonthIdx + 1);
  let currYear = todayYearNum;
  let currMonthIdx = todayMonthIdx;
  let currMonth = monthNames[todayMonthIdx];
  if (!periodMap[todayKey] && periods.length > 0) {
    const latest = periods[periods.length - 1];
    currYear = latest.year;
    currMonthIdx = latest.monthIdx;
    currMonth = latest.monthName;
  }
  const prevYear = currMonthIdx > 0 ? currYear : (currYear - 1);
  const prevMonthIdx = currMonthIdx > 0 ? (currMonthIdx - 1) : 11;
  const prevMonth = monthNames[prevMonthIdx];

  let maxDay = 0;
  targetMtdPool.forEach(function(r) {
    const d = parseInt(r[0], 10);
    if (isNaN(d) || d < 1 || d > 31) return;
    if (normMonth(r[1]) === currMonth && normYear(r[2]) === currYear) {
      if (d > maxDay) maxDay = d;
    }
  });
  if (maxDay === 0) maxDay = todayDay;

  const isNotSanggahan = function(r) {
    return !String(r[14] || '').toUpperCase().includes('SANGGAHAN DITERIMA');
  };
  const matchActiveUnit = function(r) {
    const u = String(r[9] || '').trim().toUpperCase();
    if (activeUnit === 'ALL') return CANONICAL_UNITS.indexOf(u) !== -1;
    return u === activeUnit;
  };
  const isCurrMtd = function(r) {
    const d = parseInt(r[0], 10);
    return normMonth(r[1]) === currMonth && normYear(r[2]) === currYear && !isNaN(d) && d >= 1 && d <= maxDay && matchActiveUnit(r);
  };
  const isPrevMtd = function(r) {
    const d = parseInt(r[0], 10);
    return normMonth(r[1]) === prevMonth && normYear(r[2]) === prevYear && !isNaN(d) && d >= 1 && d <= maxDay && matchActiveUnit(r);
  };

  const currMtdRecords = targetMtdPool.filter(isCurrMtd);
  const prevMtdRecords = targetMtdPool.filter(isPrevMtd);
  const currMtdClean = currMtdRecords.filter(isNotSanggahan);
  const prevMtdClean = prevMtdRecords.filter(isNotSanggahan);
  const currNet = currMtdClean.length;
  const prevNet = prevMtdClean.length;
  const currCount = currNet;
  const prevCount = prevNet;

  const diffCount = currCount - prevCount;
  const pctDiff = prevCount > 0 ? Math.round((diffCount / prevCount) * 100) : (currCount > 0 ? 100 : 0);
  const trendIcon = diffCount < 0 ? '🟢' : (diffCount > 0 ? '🔴' : '🟠');
  const signStr = diffCount > 0 ? '+' : '';

  const formatMonthShort = function(m) {
    const idx = monthNames.indexOf(String(m || '').trim().toUpperCase());
    return idx !== -1 ? shortMonths[idx] : String(m || '').substring(0, 3);
  };
  const cShort = formatMonthShort(currMonth);
  const pShort = formatMonthShort(prevMonth);

  const padRight = function(str, len) {
    const s = String(str || '');
    return s.length >= len ? s.substring(0, len) : s + ' '.repeat(len - s.length);
  };
  const padLeft = function(val, len) {
    const s = String(val);
    return s.length >= len ? s : ' '.repeat(len - s.length) + s;
  };
  const escTgHtml = function(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  };
  const normCatKey = function(raw) {
    const u = String(raw || '').trim().replace(/\s+/g, ' ').toUpperCase();
    if (!u) return 'LAINNYA';
    if (activeProduct === 'FIXED' && u === 'NOMER DUMMY') return 'PENGGUNAAN NOMER DUMMY';
    return u;
  };

  // Hitung Kategori (Fixed pakai 6 kategori baku Dashboard; Mobile dinamis dari data Mobile)
  const catCurrNet = {};
  const catPrevNet = {};
  const labelMap = {};
  if (activeProduct === 'FIXED') {
    CANONICAL_FIXED_CATS.forEach(function(item, idx) {
      catCurrNet[item.key] = 0;
      catPrevNet[item.key] = 0;
      labelMap[item.key] = { label: item.label, order: idx };
    });
  }

  let dynOrder = 10;
  currMtdClean.forEach(function(r) {
    const rawCat = String(r[11] || 'Lainnya').trim().replace(/\s+/g, ' ') || 'Lainnya';
    const k = normCatKey(rawCat);
    catCurrNet[k] = (catCurrNet[k] || 0) + 1;
    if (!labelMap[k]) labelMap[k] = { label: rawCat, order: dynOrder++ };
  });
  prevMtdClean.forEach(function(r) {
    const rawCat = String(r[11] || 'Lainnya').trim().replace(/\s+/g, ' ') || 'Lainnya';
    const k = normCatKey(rawCat);
    catPrevNet[k] = (catPrevNet[k] || 0) + 1;
    if (!labelMap[k]) labelMap[k] = { label: rawCat, order: dynOrder++ };
  });

  const sortedCatKeys = Object.keys(labelMap).sort(function(a, b) {
    const cDiff = (catCurrNet[b] || 0) - (catCurrNet[a] || 0);
    if (cDiff !== 0) return cDiff;
    const pDiff = (catPrevNet[b] || 0) - (catPrevNet[a] || 0);
    if (pDiff !== 0) return pDiff;
    return labelMap[a].order - labelMap[b].order;
  });
  const maxCatCurrNet = Math.max(1, sortedCatKeys.reduce(function(mx, k) {
    return Math.max(mx, catCurrNet[k] || 0);
  }, 0));

  // Unit Breakdown (4 unit resmi Dashboard MATA, konsisten dengan total bersih)
  const unitCurr = {};
  const unitPrev = {};
  CANONICAL_UNITS.forEach(function(u) { unitCurr[u] = 0; unitPrev[u] = 0; });
  currMtdClean.forEach(function(r) {
    const u = String(r[9] || '').trim().toUpperCase();
    if (unitCurr[u] !== undefined) unitCurr[u]++;
  });
  prevMtdClean.forEach(function(r) {
    const u = String(r[9] || '').trim().toUpperCase();
    if (unitPrev[u] !== undefined) unitPrev[u]++;
  });

  // Satu blok <pre> utuh agar bisa di-copy sekaligus + badge produk jelas ([FIXED] vs [MOBILE])
  const headerUnitLabel = activeUnit === 'ALL' ? 'ALL UNIT' : activeUnit;
  const prodBadge = activeProduct === 'MOBILE' ? '📱 [MOBILE]' : '🌐 [FIXED]';
  const lines = [];
  lines.push(`${prodBadge} Laporan Bad tiket \u2013 ${headerUnitLabel}`);
  const dataYearSuffix = currYear !== todayYearNum ? (' ' + currYear) : '';
  lines.push(`${todayDay} ${todayShortName} ${todayYear} | Data terakhir: ${maxDay} ${cShort}${dataYearSuffix}`);
  lines.push('\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500');

  const pctStr = prevCount === 0 && currCount > 0 ? 'baru' : `${signStr}${pctDiff}% (${signStr}${diffCount})`;
  lines.push(`${padRight(`${pShort} (1\u2013${maxDay})`, 11)} ${prevCount} tiket`);
  lines.push(`${padRight(`${cShort} (1\u2013${maxDay})`, 11)} ${currCount} tiket`);
  lines.push(`${padRight('Tren', 11)} ${trendIcon} ${pctStr}`);
  lines.push('');

  lines.push(`KATEGORI (${pShort} \u2192 ${cShort})`);
  if (sortedCatKeys.length === 0) {
    lines.push('Belum ada temuan pada periode ini.');
  } else {
    sortedCatKeys.forEach(function(catKey) {
      const cVal = catCurrNet[catKey] || 0;
      const pVal = catPrevNet[catKey] || 0;
      const diff = cVal - pVal;
      const dot = diff < 0 ? '🟢' : (diff > 0 ? '🔴' : '🟠');
      let deltaTxt = '0%';
      let diffNote = '';
      if (pVal === 0 && cVal > 0) {
        deltaTxt = 'baru';
        diffNote = ` (+${cVal})`;
      } else if (pVal > 0) {
        const p = Math.round((diff / pVal) * 100);
        deltaTxt = (p > 0 ? '+' : '') + p + '%';
        diffNote = diff !== 0 ? ` (${diff > 0 ? '+' : ''}${diff})` : '';
      }
      let bar = '';
      if (cVal > 0) {
        const len = Math.round((cVal / maxCatCurrNet) * 5);
        bar = len > 0 ? '█'.repeat(len) : '▏';
      }
      lines.push(`${dot} ${labelMap[catKey].label}`);
      lines.push(`   ${padLeft(pVal, 3)} \u2192 ${padLeft(cVal, 3)}  ${padRight(bar, 5)}  ${padLeft(deltaTxt, 5)}${diffNote}`);
    });
  }

  if (sortedCatKeys.length > 0) {
    const topKey = sortedCatKeys[0];
    const topCVal = catCurrNet[topKey] || 0;
    const topPVal = catPrevNet[topKey] || 0;
    const topShare = currNet > 0 ? Math.round((topCVal / currNet) * 100) : 0;
    const topDiff = topCVal - topPVal;
    const topSign = topDiff >= 0 ? '+' : '';
    lines.push('');
    lines.push(`${labelMap[topKey].label} = ${topShare}% dari total (${topSign}${topDiff} vs ${pShort})`);
  }

  if (activeUnit === 'ALL') {
    lines.push('');
    lines.push(`PER UNIT (${pShort} \u2192 ${cShort})`);
    CANONICAL_UNITS.forEach(function(u) {
      const cVal = unitCurr[u] || 0;
      const pVal = unitPrev[u] || 0;
      const diff = cVal - pVal;
      const dot = diff < 0 ? '🟢' : (diff > 0 ? '🔴' : '🟠');
      let deltaTxt = '0%';
      if (pVal === 0 && cVal > 0) deltaTxt = 'baru';
      else if (pVal > 0) {
        const p = Math.round((diff / pVal) * 100);
        deltaTxt = (p > 0 ? '+' : '') + p + '%';
      }
      lines.push(`${dot} ${padRight(u, 15)} ${padLeft(pVal, 3)} \u2192 ${padLeft(cVal, 3)}  ${padLeft(deltaTxt, 5)}`);
    });
  }

  const msg = `<pre><code class="language-text">${escTgHtml(lines.join('\n'))}</code></pre>\n🔗 <a href="https://dashboard-mata.vercel.app">Buka Dashboard MATA</a>`;

  return { text: msg, reply_markup: null, activeUnit: activeUnit, activeProduct: activeProduct };
}

/**
 * Bangun dan cache seluruh 10 variasi Telegram (5 Fixed + 5 Mobile) di CacheService Apps Script
 */
function getAllTelegramUnitViews_(preloadedFixed, preloadedMobile, forceRefresh) {
  let cache = null;
  try {
    if (!preloadedFixed && !forceRefresh && typeof CacheService !== 'undefined') {
      cache = CacheService.getScriptCache();
      const cachedRaw = cache.get('mata_tg_views_v6');
      if (cachedRaw) {
        const parsed = JSON.parse(cachedRaw);
        if (parsed && parsed['FIXED:ALL'] && parsed['MOBILE:ALL']) return parsed;
      }
    }
  } catch (ignore) {}

  let fixedRecs = preloadedFixed;
  let mobileRecs = preloadedMobile;
  if (!fixedRecs) {
    const ss = SpreadsheetApp.getActiveSpreadsheet();
    const tz = Session.getScriptTimeZone();
    const sortAlphaNum = (a, b) => String(a).localeCompare(String(b), undefined, { numeric: true, sensitivity: 'base' });
    const sheetFixed = ss.getSheetByName('Data');
    const sheetMobile = ss.getSheetByName('Data2');
    fixedRecs = sheetFixed ? extractSheetRecords_(sheetFixed, tz, sortAlphaNum).rawRecords : [];
    mobileRecs = sheetMobile ? extractSheetRecords_(sheetMobile, tz, sortAlphaNum).rawRecords : [];
  }

  const allProducts = ['FIXED', 'MOBILE'];
  const allUnits = ['ALL', 'CC SEMARANG', 'CC BANDUNG', 'ECARE SEMARANG', 'ECARE BANDUNG'];
  const views = {};
  allProducts.forEach(function(p) {
    allUnits.forEach(function(u) {
      const built = buildTelegramReportPayload_(fixedRecs, mobileRecs || [], u, p);
      views[p + ':' + u] = { text: built.text, reply_markup: built.reply_markup };
    });
  });

  try {
    if (!cache && typeof CacheService !== 'undefined') cache = CacheService.getScriptCache();
    if (cache) cache.put('mata_tg_views_v6', JSON.stringify(views), 300);
  } catch (ignore) {}

  return views;
}

/**
 * Menghasilkan dan mengirimkan laporan Telegram:
 * - Tanpa parameter (jadwal 07:00 & 15:00 WIB): kirim langsung 2 laporan (FIXED ALL UNIT & MOBILE ALL UNIT) tanpa tombol inline
 * - Dengan parameter unitFilter & productFilter: kirim hanya target spesifik tersebut
 */
function generateTelegramMtdReport(unitFilter, productFilter) {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  const tz = Session.getScriptTimeZone();
  const sortAlphaNum = (a, b) => String(a).localeCompare(String(b), undefined, { numeric: true, sensitivity: 'base' });

  const sheetFixed = ss.getSheetByName('Data');
  const sheetMobile = ss.getSheetByName('Data2');

  const fixedRecs = sheetFixed ? extractSheetRecords_(sheetFixed, tz, sortAlphaNum).rawRecords : [];
  const mobileRecs = sheetMobile ? extractSheetRecords_(sheetMobile, tz, sortAlphaNum).rawRecords : [];

  const views = getAllTelegramUnitViews_(fixedRecs, mobileRecs);
  // Google Apps Script time-driven trigger selalu mengirim objek Event `e` sebagai argumen pertama.
  // Hanya perlakukan sebagai filter spesifik jika argumen bertipe string yang tidak kosong.
  const hasExplicitUnit = typeof unitFilter === 'string' && unitFilter.trim() !== '';
  const hasExplicitProd = typeof productFilter === 'string' && productFilter.trim() !== '';

  let sendRes = { success: true, sent: [] };
  const normProd = hasExplicitProd ? productFilter.trim().toUpperCase() : '';
  const normUnit = hasExplicitUnit ? unitFilter.trim().toUpperCase() : 'ALL';
  const sendBoth = (!hasExplicitUnit && !hasExplicitProd) || normProd === 'BOTH' || normProd === 'ALL';

  if (sendBoth) {
    const prodList = ['FIXED', 'MOBILE'];
    prodList.forEach(function(p, idx) {
      if (idx > 0 && typeof Utilities !== 'undefined' && typeof Utilities.sleep === 'function') {
        Utilities.sleep(300);
      }
      const resolvedUnit = views[p + ':' + normUnit] ? normUnit : 'ALL';
      const k = p + ':' + resolvedUnit;
      const r = sendTelegramMessage(views[k].text, 'HTML', null);
      sendRes.sent.push({ product: p, unit: resolvedUnit, success: !!(r && r.success) });
      if (!r || !r.success) sendRes.success = false;
    });
  } else {
    const activeProd = normProd === 'MOBILE' ? 'MOBILE' : 'FIXED';
    const resolvedUnit = views[activeProd + ':' + normUnit] ? normUnit : 'ALL';
    const key = activeProd + ':' + resolvedUnit;
    const r = sendTelegramMessage(views[key].text, 'HTML', null);
    sendRes = {
      success: !!(r && r.success),
      sent: [{ product: activeProd, unit: resolvedUnit, success: !!(r && r.success) }],
      result: r ? r.result : null,
      error: r ? r.error : null
    };
  }

  // Pre-warm seluruh 10 variasi ke Vercel /tmp cache + pastikan Telegram webhook tetap aktif
  try {
    const props = PropertiesService.getScriptProperties();
    const token = props.getProperty('TELEGRAM_BOT_TOKEN') || TELEGRAM_CONFIG.BOT_TOKEN;
    if (token && typeof Utilities !== 'undefined' && typeof Utilities.computeHmacSha256Signature === 'function') {
      const sigBytes = Utilities.computeHmacSha256Signature('mata_tg_prewarm', token);
      const sigHex = sigBytes.map(function(b) { return ('0' + (b & 0xFF).toString(16)).slice(-2); }).join('');
      UrlFetchApp.fetch('https://dashboard-mata.vercel.app/mata-api/telegram-webhook', {
        method: 'post',
        contentType: 'application/json',
        payload: JSON.stringify({ prewarm: { sig: sigHex, views: views } }),
        muteHttpExceptions: true
      });

      const whRes = UrlFetchApp.fetch('https://api.telegram.org/bot' + token + '/getWebhookInfo', { muteHttpExceptions: true });
      const whJson = JSON.parse(whRes.getContentText() || '{}');
      const targetWhUrl = 'https://dashboard-mata.vercel.app/mata-api/telegram-webhook';
      if (whJson && whJson.ok && whJson.result && whJson.result.url !== targetWhUrl) {
        UrlFetchApp.fetch('https://api.telegram.org/bot' + token + '/setWebhook', {
          method: 'post',
          contentType: 'application/json',
          payload: JSON.stringify({ url: targetWhUrl, allowed_updates: ['message', 'callback_query'] }),
          muteHttpExceptions: true
        });
      }
    }
  } catch (e) {
    Logger.log('Prewarm/webhook check skipped: ' + e.toString());
  }

  return sendRes;
}

/**
 * Ekstrak teks polos siap copy-paste dari HTML Telegram (<pre><code class="language-text">...</code></pre>)
 */
function extractTelegramPlainText_(htmlText) {
  const raw = String(htmlText || '');
  const m = raw.match(/<pre><code class="language-text">([\s\S]*?)<\/code><\/pre>/i);
  const inner = m ? m[1] : raw.replace(/<[^>]+>/g, '');
  const unescaped = inner
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&amp;/g, '&');
  return unescaped + '\n\n\ud83d\udd17 https://dashboard-mata.vercel.app';
}

/**
 * Preview format laporan Telegram (FIXED, MOBILE, atau BOTH) tanpa mengirim ke Telegram -- khusus Superadmin
 */
function previewTelegramMtdReport(requesterUsername, unitFilter, productFilter) {
  try {
    const users = getUsersRaw_();
    const reqLc = String(requesterUsername || '').trim().toLowerCase();
    const requester = users.find(u => u.username.toLowerCase() === reqLc && u.status === 'aktif');
    if (!requester || (requester.role !== 'superadmin' && !requester.canSendTelegram)) {
      return { success: false, error: 'Akses ditolak. Anda belum memiliki izin preview/kirim laporan Telegram.' };
    }

    const ss = SpreadsheetApp.getActiveSpreadsheet();
    const tz = Session.getScriptTimeZone();
    const sortAlphaNum = (a, b) => String(a).localeCompare(String(b), undefined, { numeric: true, sensitivity: 'base' });
    const sheetFixed = ss.getSheetByName('Data');
    const sheetMobile = ss.getSheetByName('Data2');
    const fixedRecs = sheetFixed ? extractSheetRecords_(sheetFixed, tz, sortAlphaNum).rawRecords : [];
    const mobileRecs = sheetMobile ? extractSheetRecords_(sheetMobile, tz, sortAlphaNum).rawRecords : [];

    const views = getAllTelegramUnitViews_(fixedRecs, mobileRecs);
    const normUnit = (typeof unitFilter === 'string' && unitFilter.trim() !== '') ? unitFilter.trim().toUpperCase() : 'ALL';
    const normProd = (typeof productFilter === 'string' && productFilter.trim() !== '') ? productFilter.trim().toUpperCase() : 'BOTH';
    const targets = (normProd === 'BOTH' || normProd === 'ALL')
      ? ['FIXED', 'MOBILE']
      : (normProd === 'MOBILE' ? ['MOBILE'] : ['FIXED']);

    const previews = targets.map(function(p) {
      const resolvedUnit = views[p + ':' + normUnit] ? normUnit : 'ALL';
      const view = views[p + ':' + resolvedUnit];
      return {
        product: p,
        unit: resolvedUnit,
        html: view.text,
        plain_text: extractTelegramPlainText_(view.text)
      };
    });

    return { success: true, previews: previews };
  } catch (error) {
    Logger.log('Error previewTelegramMtdReport: ' + error.toString());
    return { success: false, error: error.toString() };
  }
}

/**
 * Pengaturan Pemicu Jadwal Otomatis (Daily Trigger jam 07:00 & 15:00 WIB)
 * Jalankan fungsi ini sekali dari editor Google Apps Script jika ingin laporan dikirim otomatis setiap hari pukul 07.00 & 15.00 WIB
 */
function setupDailyTelegramTrigger() {
  // Hapus trigger lama jika sudah ada
  const triggers = ScriptApp.getProjectTriggers();
  triggers.forEach(function(t) {
    if (t.getHandlerFunction() === 'generateTelegramMtdReport') {
      ScriptApp.deleteTrigger(t);
    }
  });
  
  // 1. Buat trigger harian pagi pukul 07:00 - 08:00 WIB
  ScriptApp.newTrigger('generateTelegramMtdReport')
    .timeBased()
    .atHour(7)
    .everyDays(1)
    .inTimezone('Asia/Jakarta')
    .create();

  // 2. Buat trigger harian sore pukul 15:00 - 16:00 WIB
  ScriptApp.newTrigger('generateTelegramMtdReport')
    .timeBased()
    .atHour(15)
    .everyDays(1)
    .inTimezone('Asia/Jakarta')
    .create();
    
  Logger.log('Trigger harian jam 07:00 dan 15:00 WIB berhasil dibuat!');
}
