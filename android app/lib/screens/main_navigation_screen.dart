import 'dart:async';
import 'dart:ui';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'dashboard_screen.dart';
import 'tamu_list_screen.dart';
import 'konsultasi_list_screen.dart';
import 'calendar_screen.dart';
import 'settings_screen.dart';
import '../theme/app_theme.dart';

import 'package:provider/provider.dart';
import '../providers/konsultasi_provider.dart';
import '../services/notification_service.dart';

class MainNavigationScreen extends StatefulWidget {
  const MainNavigationScreen({super.key});

  @override
  State<MainNavigationScreen> createState() => _MainNavigationScreenState();
}

class _MainNavigationScreenState extends State<MainNavigationScreen> {
  int _currentIndex = 0;
  final GlobalKey _calendarKey = GlobalKey();
  Timer? _globalNotificationTimer;
  int _lastTamuCount = -1;
  int _lastSubmittedKonsultasiCount = -1;

  @override
  void initState() {
    super.initState();
    Future.microtask(() {
      NotificationService.requestPermission();
      _startGlobalNotificationPolling();
    });
  }

  void _startGlobalNotificationPolling() {
    _globalNotificationTimer?.cancel();
    _globalNotificationTimer = Timer.periodic(const Duration(seconds: 10), (_) async {
      _checkNewNotifications();
    });
  }

  Future<void> _checkNewNotifications() async {
    if (!mounted) return;
    try {
      final notifPermohonanEnabled = await NotificationService.getSetting('notif_permohonan', defaultValue: true);
      if (!notifPermohonanEnabled) return;

      final konsultasiProv = Provider.of<KonsultasiProvider>(context, listen: false);
      await konsultasiProv.fetchDashboardStats();
      final stats = konsultasiProv.stats;

      final currentTamu = (stats['tamu_hari_ini'] ?? 0) as int;
      final currentSubmitted = (stats['konsultasi_submitted'] ?? 0) as int;

      if (_lastTamuCount != -1 && currentTamu > _lastTamuCount) {
        NotificationService.showNotification(
          title: '📌 Tamu Datang / Update Status Kunjungan',
          body: 'Ada $currentTamu pengunjung fisik tercatat di Buku Tamu hari ini.',
        );
      }
      _lastTamuCount = currentTamu;

      if (_lastSubmittedKonsultasiCount != -1 && currentSubmitted > _lastSubmittedKonsultasiCount) {
        NotificationService.showNotification(
          title: '🆕 Permohonan Konsultasi Baru',
          body: 'Ada permohonan konsultasi online baru yang diajukan ASN.',
        );
      }
      _lastSubmittedKonsultasiCount = currentSubmitted;
    } catch (_) {}
  }

  @override
  void dispose() {
    _globalNotificationTimer?.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final List<Widget> pages = [
      DashboardScreen(onNavigateTab: (index) => setState(() => _currentIndex = index)),
      const TamuListScreen(),
      const KonsultasiListScreen(),
      CalendarScreen(key: _calendarKey),
      const SettingsScreen(),
    ];

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      extendBody: true,
      body: IndexedStack(
        index: _currentIndex,
        children: pages,
      ),

      // iOS Telegram Glassmorphism Floating Navigation Dock
      bottomNavigationBar: SafeArea(
        child: Container(
          margin: const EdgeInsets.fromLTRB(16, 0, 16, 12),
          height: 66,
          child: ClipRRect(
            borderRadius: BorderRadius.circular(32),
            child: BackdropFilter(
              filter: ImageFilter.blur(sigmaX: 16, sigmaY: 16),
              child: Container(
                decoration: BoxDecoration(
                  color: Colors.white.withOpacity(0.82),
                  borderRadius: BorderRadius.circular(32),
                  border: Border.all(
                    color: Colors.white.withOpacity(0.9),
                    width: 1.5,
                  ),
                  boxShadow: [
                    BoxShadow(
                      color: AppTheme.primaryRoyalBlue.withOpacity(0.12),
                      blurRadius: 24,
                      spreadRadius: 0,
                      offset: const Offset(0, 8),
                    ),
                  ],
                ),
                child: Row(
                  children: [
                    _buildTelegramNavItem(0, Icons.dashboard_outlined, Icons.dashboard_rounded, 'Dashboard'),
                    _buildTelegramNavItem(1, Icons.menu_book_outlined, Icons.menu_book_rounded, 'Buku Tamu'),
                    _buildTelegramNavItem(2, Icons.forum_outlined, Icons.forum_rounded, 'Konsultasi'),
                    _buildTelegramNavItem(3, Icons.calendar_month_outlined, Icons.calendar_month_rounded, 'Kalender'),
                    _buildTelegramNavItem(4, Icons.settings_outlined, Icons.settings_rounded, 'Pengaturan'),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildTelegramNavItem(int index, IconData unselectedIcon, IconData selectedIcon, String label) {
    final isSelected = _currentIndex == index;

    return Expanded(
      child: GestureDetector(
        behavior: HitTestBehavior.opaque,
        onTap: () {
          setState(() => _currentIndex = index);
          if (index == 0) {
            Provider.of<KonsultasiProvider>(context, listen: false).fetchDashboardStats();
          } else if (index == 3) {
            dynamic state = _calendarKey.currentState;
            state?.fetchEvents();
          }
        },
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 250),
          curve: Curves.fastOutSlowIn,
          margin: const EdgeInsets.symmetric(horizontal: 4, vertical: 6),
          padding: const EdgeInsets.symmetric(vertical: 4),
          decoration: BoxDecoration(
            color: isSelected
                ? AppTheme.primaryRoyalBlue.withOpacity(0.12)
                : Colors.transparent,
            borderRadius: BorderRadius.circular(22),
            border: isSelected
                ? Border.all(color: AppTheme.primaryRoyalBlue.withOpacity(0.25), width: 1.2)
                : Border.all(color: Colors.transparent),
          ),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              AnimatedScale(
                scale: isSelected ? 1.12 : 1.0,
                duration: const Duration(milliseconds: 250),
                curve: Curves.easeOutBack,
                child: Icon(
                  isSelected ? selectedIcon : unselectedIcon,
                  color: isSelected ? AppTheme.primaryRoyalBlue : const Color(0xFF64748B),
                  size: 21,
                ),
              ),
              const SizedBox(height: 3),
              AnimatedDefaultTextStyle(
                duration: const Duration(milliseconds: 200),
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 10,
                  fontWeight: isSelected ? FontWeight.w800 : FontWeight.w600,
                  color: isSelected ? AppTheme.primaryRoyalBlue : const Color(0xFF64748B),
                ),
                child: Text(
                  label,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
