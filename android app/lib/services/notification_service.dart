import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'api_service.dart';

@pragma('vm:entry-point')
Future<void> _firebaseMessagingBackgroundHandler(RemoteMessage message) async {
  await Firebase.initializeApp();
  debugPrint("Handling background FCM message: ${message.messageId}");
  // System tray notification is handled automatically by Android when notification payload is present
}

class NotificationService {
  static final FlutterLocalNotificationsPlugin _notificationsPlugin =
      FlutterLocalNotificationsPlugin();

  static bool _isInitialized = false;
  static String? fcmToken;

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
      // 1. Inisialisasi Firebase Core
      await Firebase.initializeApp();
      FirebaseMessaging.onBackgroundMessage(_firebaseMessagingBackgroundHandler);

      // 2. Inisialisasi Flutter Local Notifications
      const androidSettings = AndroidInitializationSettings('@mipmap/ic_launcher');
      const initSettings = InitializationSettings(android: androidSettings);
      await _notificationsPlugin.initialize(initSettings);

      if (Platform.isAndroid) {
        final androidPlugin = _notificationsPlugin.resolvePlatformSpecificImplementation<
            AndroidFlutterLocalNotificationsPlugin>();

        await androidPlugin?.createNotificationChannel(_channel);
        await androidPlugin?.requestNotificationsPermission();
      }

      // 3. Konfigurasi Firebase Messaging Foreground Presentation
      await FirebaseMessaging.instance.setForegroundNotificationPresentationOptions(
        alert: true,
        badge: true,
        sound: true,
      );

      // 4. Request Izin Notifikasi Firebase
      final settings = await FirebaseMessaging.instance.requestPermission(
        alert: true,
        badge: true,
        sound: true,
        provisional: false,
      );
      debugPrint('User granted Firebase permission: ${settings.authorizationStatus}');

      // 5. Listener Pesan Masuk Saat Aplikasi Terbuka (Foreground)
      FirebaseMessaging.onMessage.listen((RemoteMessage message) {
        debugPrint('FCM Foreground message received: ${message.notification?.title}');
        final notif = message.notification;
        if (notif != null) {
          showNotification(
            title: notif.title ?? 'Notifikasi BKPSDM',
            body: notif.body ?? '',
          );
        }
      });

      // 6. Ambil FCM Device Token
      fcmToken = await FirebaseMessaging.instance.getToken();
      debugPrint('FCM Device Token: $fcmToken');

      // 7. Token Refresh Listener
      FirebaseMessaging.instance.onTokenRefresh.listen((newToken) {
        fcmToken = newToken;
        debugPrint('FCM Token Refreshed: $newToken');
        syncTokenWithBackend();
      });

      // Sync ke backend jika sudah ada sesi login
      await syncTokenWithBackend();

      _isInitialized = true;
    } catch (e) {
      debugPrint('NotificationService init error: $e');
    }
  }

  static Future<Map<String, dynamic>> syncTokenWithBackend() async {
    try {
      fcmToken ??= await FirebaseMessaging.instance.getToken();
      if (fcmToken == null || fcmToken!.isEmpty) {
        return {'success': false, 'message': 'FCM Token belum tersedia dari Google Play Services.'};
      }
      final ok = await ApiService.syncFcmToken(fcmToken!);
      if (ok) {
        return {'success': true, 'token': fcmToken, 'message': 'Token Firebase berhasil didaftarkan ke server.'};
      } else {
        return {'success': false, 'message': 'Gagal mengirim token ke server backend BKPSDM.'};
      }
    } catch (e) {
      debugPrint('Sync FCM token error: $e');
      return {'success': false, 'message': 'Error Firebase: $e'};
    }
  }

  static Future<bool> requestPermission() async {
    if (kIsWeb || !Platform.isAndroid) return true;
    try {
      final androidPlugin = _notificationsPlugin.resolvePlatformSpecificImplementation<
          AndroidFlutterLocalNotificationsPlugin>();
      final granted = await androidPlugin?.requestNotificationsPermission();
      await FirebaseMessaging.instance.requestPermission();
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

