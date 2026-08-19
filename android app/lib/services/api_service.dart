import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config/api_config.dart';

class ApiService {
  static Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token');
  }

  static Future<Map<String, String>> _getHeaders() async {
    final token = await getToken();
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  // POST Login
  static Future<Map<String, dynamic>> login(String login, String password) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/login');
    try {
      final response = await http.post(
        url,
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
        body: jsonEncode({'login': login, 'password': password}),
      ).timeout(const Duration(seconds: 25));

      if (response.statusCode == 200 || response.statusCode == 401 || response.statusCode == 403 || response.statusCode == 422) {
        return jsonDecode(response.body);
      } else {
        return {
          'success': false,
          'message': 'Server merespon dengan status error ${response.statusCode}.',
        };
      }
    } on SocketException catch (_) {
      throw 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda atau URL Server di ikon pengaturan.';
    } on FormatException catch (_) {
      throw 'Format respon dari server tidak sesuai. Pastikan URL server mengarah ke backend BKPSDM API.';
    } catch (e) {
      if (e.toString().contains('TimeoutException')) {
        throw 'Waktu koneksi ke server habis (Timeout). Server Render mungkin sedang bangun (warm-up). Silakan coba lagi.';
      }
      rethrow;
    }
  }

  // GET Profile (me)
  static Future<Map<String, dynamic>> getMe() async {
    final url = Uri.parse('${ApiConfig.baseUrl}/me');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return jsonDecode(response.body);
  }

  // POST FCM Token
  static Future<bool> syncFcmToken(String fcmToken) async {
    final token = await getToken();
    if (token == null) return false;
    final url = Uri.parse('${ApiConfig.baseUrl}/fcm-token');
    final headers = await _getHeaders();
    try {
      final res = await http.post(
        url,
        headers: headers,
        body: jsonEncode({'fcm_token': fcmToken}),
      );
      return res.statusCode == 200;
    } catch (_) {
      return false;
    }
  }

  // POST Logout
  static Future<void> logout() async {
    try {
      final url = Uri.parse('${ApiConfig.baseUrl}/logout');
      final headers = await _getHeaders();
      await http.post(url, headers: headers);
    } catch (_) {}
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
  }

  // GET Dashboard Stats
  static Future<Map<String, dynamic>> getDashboardStats() async {
    final url = Uri.parse('${ApiConfig.baseUrl}/dashboard-stats');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return jsonDecode(response.body);
  }

  // GET Buku Tamu Digital (With filter: today, terlewat, all)
  static Future<Map<String, dynamic>> getTamu({String filter = 'today', String? search}) async {
    String endpoint = '${ApiConfig.baseUrl}/tamu?filter=$filter';
    if (search != null && search.isNotEmpty) {
      endpoint += '&search=$search';
    }
    final url = Uri.parse(endpoint);
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return jsonDecode(response.body);
  }

  // GET Calendar Events (Janji Temu & Konsultasi)
  static Future<Map<String, dynamic>> getCalendarEvents() async {
    final url = Uri.parse('${ApiConfig.baseUrl}/calendar-events');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return jsonDecode(response.body);
  }

  // GET Konsultasi Online List
  static Future<Map<String, dynamic>> getKonsultasi({
    String status = 'all',
    String scope = 'my',
    String? search,
  }) async {
    String endpoint = '${ApiConfig.baseUrl}/konsultasi?status=$status&scope=$scope';
    if (search != null && search.isNotEmpty) {
      endpoint += '&search=$search';
    }
    final url = Uri.parse(endpoint);
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return jsonDecode(response.body);
  }

  // GET Messages Detail
  static Future<Map<String, dynamic>> getMessages(int id) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/konsultasi/$id/messages');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return jsonDecode(response.body);
  }

  // POST Send Message with Attachments
  static Future<Map<String, dynamic>> sendMessage({
    required int id,
    String? message,
    List<File>? attachments,
  }) async {
    final token = await getToken();
    final url = Uri.parse('${ApiConfig.baseUrl}/konsultasi/$id/messages');

    var request = http.MultipartRequest('POST', url);
    request.headers['Accept'] = 'application/json';
    if (token != null) {
      request.headers['Authorization'] = 'Bearer $token';
    }

    if (message != null && message.trim().isNotEmpty) {
      request.fields['message'] = message.trim();
    }

    if (attachments != null && attachments.isNotEmpty) {
      for (var file in attachments) {
        request.files.add(
          await http.MultipartFile.fromPath('attachments[]', file.path),
        );
      }
    }

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
    return jsonDecode(response.body);
  }

  // POST Set Schedule
  static Future<Map<String, dynamic>> setSchedule({
    required int id,
    required String metodePenanganan,
    String? jadwalPertemuan,
    String? linkGmeet,
    String? catatanStaff,
  }) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/konsultasi/$id/schedule');
    final headers = await _getHeaders();
    final response = await http.post(
      url,
      headers: headers,
      body: jsonEncode({
        'metode_penanganan': metodePenanganan,
        'jadwal_pertemuan': jadwalPertemuan,
        'link_gmeet': linkGmeet,
        'catatan_staff': catatanStaff,
      }),
    );
    return jsonDecode(response.body);
  }

  // POST Close Konsultasi
  static Future<Map<String, dynamic>> closeKonsultasi(int id) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/konsultasi/$id/close');
    final headers = await _getHeaders();
    final response = await http.post(url, headers: headers);
    return jsonDecode(response.body);
  }

  // GET Daftar Staf untuk Alih Penanganan
  static Future<List<Map<String, dynamic>>> getStaffList() async {
    final url = Uri.parse('${ApiConfig.baseUrl}/staff-list');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    final data = jsonDecode(response.body);
    if (data['success'] == true) {
      return List<Map<String, dynamic>>.from(data['data'] ?? []);
    }
    return [];
  }

  // POST Transfer / Alihkan Konsultasi ke Staf Lain
  static Future<Map<String, dynamic>> transferKonsultasi({
    required int id,
    required int targetStaffId,
  }) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/konsultasi/$id/transfer');
    final headers = await _getHeaders();
    try {
      final response = await http.post(
        url,
        headers: headers,
        body: jsonEncode({'target_staff_id': targetStaffId}),
      ).timeout(const Duration(seconds: 15));

      final data = jsonDecode(response.body);
      if (data is Map<String, dynamic>) {
        return data;
      }
      return {
        'success': response.statusCode >= 200 && response.statusCode < 300,
        'message': 'Penanganan konsultasi berhasil dialihkan.',
      };
    } catch (e) {
      return {
        'success': false,
        'message': 'Gagal memproses pengalihan: $e',
      };
    }
  }

  // GET Rekap & Pelaporan
  static Future<Map<String, dynamic>> getLaporan({
    String jenisLaporan = 'tamu',
    required String periodeMulai,
    required String periodeSelesai,
  }) async {
    final url = Uri.parse(
      '${ApiConfig.baseUrl}/laporan?jenis_laporan=$jenisLaporan&periode_mulai=$periodeMulai&periode_selesai=$periodeSelesai',
    );
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return jsonDecode(response.body);
  }

  // Get Export Excel (CSV Content)
  static Future<String> getExportExcelContent({
    required String jenisLaporan,
    required String periodeMulai,
    required String periodeSelesai,
  }) async {
    final url = Uri.parse(
      '${ApiConfig.baseUrl}/laporan/export/excel?jenis_laporan=$jenisLaporan&periode_mulai=$periodeMulai&periode_selesai=$periodeSelesai',
    );
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return response.body;
  }

  // Get Export PDF HTML Content
  static Future<String> getExportPdfContent({
    required String jenisLaporan,
    required String periodeMulai,
    required String periodeSelesai,
  }) async {
    final url = Uri.parse(
      '${ApiConfig.baseUrl}/laporan/export/pdf?jenis_laporan=$jenisLaporan&periode_mulai=$periodeMulai&periode_selesai=$periodeSelesai',
    );
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return response.body;
  }

  // Get Export PDF URL
  static Future<String> getExportPdfUrl({
    required String jenisLaporan,
    required String periodeMulai,
    required String periodeSelesai,
  }) async {
    return '${ApiConfig.baseUrl}/laporan/export/pdf?jenis_laporan=$jenisLaporan&periode_mulai=$periodeMulai&periode_selesai=$periodeSelesai';
  }

  // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  // Buat Kunjungan & Aduan Baru (Resepsionis / Super Admin)
  // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

  // GET Daftar Masalah (LayananOnlineKategori)
  static Future<List<Map<String, dynamic>>> getMasalah() async {
    final url = Uri.parse('${ApiConfig.baseUrl}/masalah');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    final data = jsonDecode(response.body);
    if (data['success'] == true) {
      return List<Map<String, dynamic>>.from(data['data'] ?? []);
    }
    return [];
  }

  // GET Bidang Aktif
  static Future<List<Map<String, dynamic>>> getBidangs() async {
    final url = Uri.parse('${ApiConfig.baseUrl}/bidangs');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    final data = jsonDecode(response.body);
    if (data['success'] == true) {
      return List<Map<String, dynamic>>.from(data['data'] ?? []);
    }
    return [];
  }

  // GET Pegawai per Bidang
  static Future<List<Map<String, dynamic>>> getPegawaiByBidang(int bidangId) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/bidangs/$bidangId/pegawai');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    final data = jsonDecode(response.body);
    if (data['success'] == true) {
      return List<Map<String, dynamic>>.from(data['data'] ?? []);
    }
    return [];
  }

  // GET Kategori Pengaduan
  static Future<List<Map<String, dynamic>>> getKategoriPengaduan() async {
    final url = Uri.parse('${ApiConfig.baseUrl}/kategori-pengaduan');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    final data = jsonDecode(response.body);
    if (data['success'] == true) {
      return List<Map<String, dynamic>>.from(data['data'] ?? []);
    }
    return [];
  }

  // GET Cari Tamu (Autocomplete)
  static Future<List<Map<String, dynamic>>> searchTamu(String query) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/tamu/search?q=$query');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    final data = jsonDecode(response.body);
    if (data['success'] == true) {
      return List<Map<String, dynamic>>.from(data['data'] ?? []);
    }
    return [];
  }

  // POST Buat Kunjungan / Aduan Baru
  static Future<Map<String, dynamic>> storeCheckin({
    required String jenisTamu,
    int? tamuId,
    String? nama,
    String? nip,
    String? noHp,
    String? instansiOpd,
    int? masalahId,
    int? bidangTujuanId,
    int? pegawaiId,
    required String keperluan,
    required String jenisKunjungan,
    required String waktuDiajukan,
    int? kategoriId,
    String? isiAduan,
  }) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/checkin');
    final headers = await _getHeaders();
    final body = <String, dynamic>{
      'jenis_tamu': jenisTamu,
      'keperluan': keperluan,
      'jenis_kunjungan': jenisKunjungan,
      'waktu_diajukan': waktuDiajukan,
    };
    if (masalahId != null) body['masalah_id'] = masalahId;
    if (bidangTujuanId != null) body['bidang_tujuan_id'] = bidangTujuanId;
    if (tamuId != null) body['tamu_id'] = tamuId;
    if (nama != null) body['nama'] = nama;
    if (nip != null) body['nip'] = nip;
    if (noHp != null) body['no_hp'] = noHp;
    if (instansiOpd != null) body['instansi_opd'] = instansiOpd;
    if (pegawaiId != null) body['pegawai_id'] = pegawaiId;
    if (kategoriId != null) body['kategori_id'] = kategoriId;
    if (isiAduan != null) body['isi_aduan'] = isiAduan;

    final response = await http.post(url, headers: headers, body: jsonEncode(body));
    return jsonDecode(response.body);
  }

  // POST Check-Out Tamu (Selesai / Pertemuan Lanjutan)
  static Future<Map<String, dynamic>> checkoutTamu({
    required int appointmentId,
    required String checkoutStatus,
    String? waktuPertemuanSelanjutnya,
    String? keperluanSelanjutnya,
    int? masalahSelanjutnyaId,
    int? bidangSelanjutnyaId,
    int? pegawaiSelanjutnyaId,
  }) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/tamu/$appointmentId/checkout');
    final headers = await _getHeaders();
    final body = <String, dynamic>{
      'checkout_status': checkoutStatus,
    };
    if (waktuPertemuanSelanjutnya != null) body['waktu_pertemuan_selanjutnya'] = waktuPertemuanSelanjutnya;
    if (keperluanSelanjutnya != null) body['keperluan_selanjutnya'] = keperluanSelanjutnya;
    if (masalahSelanjutnyaId != null) body['masalah_selanjutnya_id'] = masalahSelanjutnyaId;
    if (bidangSelanjutnyaId != null) body['bidang_selanjutnya_id'] = bidangSelanjutnyaId;
    if (pegawaiSelanjutnyaId != null) body['pegawai_selanjutnya_id'] = pegawaiSelanjutnyaId;

    final response = await http.post(url, headers: headers, body: jsonEncode(body));
    return jsonDecode(response.body);
  }

  // GET Master Database Tamu
  static Future<Map<String, dynamic>> getDatabaseTamu({String? search, int page = 1}) async {
    final searchParam = search != null && search.isNotEmpty ? '&search=$search' : '';
    final url = Uri.parse('${ApiConfig.baseUrl}/database-tamu?page=$page$searchParam');
    final headers = await _getHeaders();
    final response = await http.get(url, headers: headers);
    return jsonDecode(response.body);
  }
}
