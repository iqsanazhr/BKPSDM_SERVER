import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:shared_preferences/shared_preferences.dart';

class NotificationService {
  static final FlutterLocalNotificationsPlugin _notificationsPlugin =
      FlutterLocalNotificationsPlugin();

  static bool _isInitialized = false;

  static const AndroidNotificationChannel _channel = AndroidNotificationChannel(
    'bkpsdm_staf_high_importance_v3',
    'Notifikasi BKPSDM Staf',
    description: 'Channel resmi notifikasi status bar aplikasi staf BKPSDM',
    importance: Importance.max,
    playSound: true,
    enableVibration: true,
  );

  static Future<void> init() async {
    if (kIsWeb || (!Platform.isAndroid && !Platform.isIOS)) return;

    try {
      const androidSettings = AndroidInitializationSettings('@mipmap/ic_launcher');
      const initSettings = InitializationSettings(android: androidSettings);

      await _notificationsPlugin.initialize(initSettings);

      if (Platform.isAndroid) {
        final androidPlugin = _notificationsPlugin.resolvePlatformSpecificImplementation<
            AndroidFlutterLocalNotificationsPlugin>();

        // Explicitly create notification channel
        await androidPlugin?.createNotificationChannel(_channel);

        // Request permission for Android 13+ (POST_NOTIFICATIONS)
        await androidPlugin?.requestNotificationsPermission();
      }

      _isInitialized = true;
    } catch (e) {
      debugPrint('NotificationService init error: $e');
    }
  }

  static Future<bool> requestPermission() async {
    if (kIsWeb || !Platform.isAndroid) return true;
    try {
      final androidPlugin = _notificationsPlugin.resolvePlatformSpecificImplementation<
          AndroidFlutterLocalNotificationsPlugin>();
      final granted = await androidPlugin?.requestNotificationsPermission();
      return granted ?? true;
    } catch (_) {
      return false;
    }
  }

  static Future<bool> showNotification({
    required String title,
    required String body,
  }) async {
    if (kIsWeb || (!Platform.isAndroid && !Platform.isIOS)) return false;

    if (!_isInitialized) {
      await init();
    }

    try {
      final androidDetails = AndroidNotificationDetails(
        _channel.id,
        _channel.name,
        channelDescription: _channel.description,
        importance: Importance.max,
        priority: Priority.high,
        showWhen: true,
        enableVibration: true,
        playSound: true,
        icon: '@mipmap/ic_launcher',
        ticker: 'Notifikasi BKPSDM',
      );

      final notificationDetails = NotificationDetails(android: androidDetails);
      final id = (DateTime.now().millisecondsSinceEpoch ~/ 1000) & 0x7FFFFFFF;

      await _notificationsPlugin.show(
        id,
        title,
        body,
        notificationDetails,
      );
      return true;
    } catch (e) {
      debugPrint('NotificationService show error: $e');
      return false;
    }
  }

  static Future<void> setSetting(String key, bool value) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      await prefs.setBool(key, value);
    } catch (_) {}
  }

  static Future<bool> getSetting(String key, {bool defaultValue = true}) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      return prefs.getBool(key) ?? defaultValue;
    } catch (_) {
      return defaultValue;
    }
  }
}
