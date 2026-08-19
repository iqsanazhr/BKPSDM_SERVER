import 'dart:io';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:intl/date_symbol_data_local.dart';
import 'config/api_config.dart';
import 'providers/auth_provider.dart';
import 'providers/tamu_provider.dart';
import 'providers/konsultasi_provider.dart';
import 'screens/login_screen.dart';
import 'screens/main_navigation_screen.dart';
import 'screens/video_splash_screen.dart';
import 'theme/app_theme.dart';

import 'services/notification_service.dart';

class MyHttpOverrides extends HttpOverrides {
  @override
  HttpClient createHttpClient(SecurityContext? context) {
    return super.createHttpClient(context)
      ..badCertificateCallback = (X509Certificate cert, String host, int port) => true;
  }
}

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  HttpOverrides.global = MyHttpOverrides();
  await ApiConfig.loadSavedUrl();
  await initializeDateFormatting('id', null);
  await NotificationService.init();
  runApp(const BkpsdmStaffApp());
}

class BkpsdmStaffApp extends StatelessWidget {
  const BkpsdmStaffApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()),
        ChangeNotifierProvider(create: (_) => TamuProvider()),
        ChangeNotifierProvider(create: (_) => KonsultasiProvider()),
      ],
      child: MaterialApp(
        title: 'SAPA BKPSDM',
        debugShowCheckedModeBanner: false,
        theme: AppTheme.lightTheme,
        home: const VideoSplashScreen(),
      ),
    );
  }
}

class AuthWrapper extends StatelessWidget {
  const AuthWrapper({super.key});

  @override
  Widget build(BuildContext context) {
    final authProvider = Provider.of<AuthProvider>(context);

    if (authProvider.isLoggedIn) {
      return const MainNavigationScreen();
    } else {
      return const LoginScreen();
    }
  }
}
