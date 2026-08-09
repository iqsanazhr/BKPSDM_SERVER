import 'package:shared_preferences/shared_preferences.dart';

class ApiConfig {
  // Default Localhost Server URL (http://10.0.2.2:8000 untuk Android Emulator, atau http://127.0.0.1:8000)
  static const String defaultLocalUrl = 'http://10.0.2.2:8000';
  static String baseUrl = '$defaultLocalUrl/api/v1';
  static String storageUrl = '$defaultLocalUrl/storage/';

  static Future<void> loadSavedUrl() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final savedUrl = prefs.getString('custom_server_url');
      if (savedUrl != null && savedUrl.trim().isNotEmpty) {
        // Hapus URL remote lama agar aplikasi menggunakan localhost default
        if (savedUrl.contains('onrender.com') || savedUrl.contains('.run.app')) {
          await prefs.remove('custom_server_url');
          resetToDefaultUrl();
        } else {
          setCustomUrl(savedUrl, save: false);
        }
      }
    } catch (_) {}
  }

  static void resetToDefaultUrl() async {
    baseUrl = '$defaultLocalUrl/api/v1';
    storageUrl = '$defaultLocalUrl/storage/';
    try {
      final prefs = await SharedPreferences.getInstance();
      await prefs.remove('custom_server_url');
    } catch (_) {}
  }

  static void setCustomUrl(String input, {bool save = true}) async {
    if (input.trim().isEmpty) return;

    String cleanInput = input.trim();
    
    // Check if user provided full URL like https://xyz.run.app or http://192.168.1.5:8000
    if (cleanInput.startsWith('http://') || cleanInput.startsWith('https://')) {
      cleanInput = cleanInput.replaceAll(RegExp(r'/+$'), '');
      if (cleanInput.endsWith('/api/v1')) {
        baseUrl = cleanInput;
        storageUrl = '${cleanInput.replaceAll('/api/v1', '')}/storage/';
      } else {
        baseUrl = '$cleanInput/api/v1';
        storageUrl = '$cleanInput/storage/';
      }
    } else {
      // If user typed domain like bkpsdm-admin-datatamu-384555555844.asia-southeast2.run.app
      if (cleanInput.contains('.run.app') || cleanInput.contains('.onrender.com') || cleanInput.contains('.com') || cleanInput.contains('.go.id')) {
        baseUrl = 'https://$cleanInput/api/v1';
        storageUrl = 'https://$cleanInput/storage/';
      } else {
        // Fallback for IP address with port 8000
        String cleanIp = cleanInput.replaceAll(':8000', '').replaceAll('/api/v1', '');
        baseUrl = 'http://$cleanIp:8000/api/v1';
        storageUrl = 'http://$cleanIp:8000/storage/';
      }
    }

    if (save) {
      try {
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('custom_server_url', input);
      } catch (_) {}
    }
  }

  // Alias for backward compatibility
  static void setCustomIp(String ip) => setCustomUrl(ip);
}
