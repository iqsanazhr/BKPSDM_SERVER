import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';
import '../services/notification_service.dart';

class AuthProvider with ChangeNotifier {
  UserModel? _user;
  bool _isLoading = false;
  bool _isLoggedIn = false;
  String? _errorMessage;

  UserModel? get user => _user;
  bool get isLoading => _isLoading;
  bool get isLoggedIn => _isLoggedIn;
  String? get errorMessage => _errorMessage;

  AuthProvider() {
    checkLoginStatus();
  }

  Future<void> checkLoginStatus() async {
    final token = await ApiService.getToken();
    if (token != null) {
      try {
        final res = await ApiService.getMe();
        if (res['success'] == true && res['user'] != null) {
          _user = UserModel.fromJson(res['user']);
          _isLoggedIn = true;
          NotificationService.syncTokenWithBackend();
        } else {
          await logout();
        }
      } catch (_) {
        // Jika token kedaluwarsa / server menolak token, logout otomatis
        await logout();
      }
    } else {
      _isLoggedIn = false;
    }
    notifyListeners();
  }

  Future<bool> login(String loginInput, String password) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final res = await ApiService.login(loginInput, password);

      if (res['success'] == true) {
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', res['token']);

        _user = UserModel.fromJson(res['user']);
        _isLoggedIn = true;
        _isLoading = false;
        notifyListeners();
        NotificationService.syncTokenWithBackend();
        return true;
      } else {
        _errorMessage = res['message'] ?? 'NIP/Email/Username atau kata sandi tidak sesuai.';
        _isLoading = false;
        notifyListeners();
        return false;
      }
    } catch (e) {
      _errorMessage = e.toString().replaceAll('Exception: ', '');
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<void> logout() async {
    await ApiService.logout();
    _user = null;
    _isLoggedIn = false;
    notifyListeners();
  }
}
