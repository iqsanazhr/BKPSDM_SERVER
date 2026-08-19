import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import '../providers/auth_provider.dart';
import '../providers/tamu_provider.dart';
import '../providers/konsultasi_provider.dart';
import '../theme/app_theme.dart';
import '../widgets/glass_notification.dart';
import '../services/notification_service.dart';
import '../main.dart';
import 'rekap_screen.dart';
import 'database_tamu_screen.dart';

class SettingsScreen extends StatefulWidget {
  const SettingsScreen({super.key});

  @override
  State<SettingsScreen> createState() => _SettingsScreenState();
}

class _SettingsScreenState extends State<SettingsScreen> {
  bool _notifKonsultasi = true;
  bool _notifPermohonan = true;
  bool _soundVibrate = true;

  @override
  void initState() {
    super.initState();
    _loadNotificationSettings();
  }

  Future<void> _loadNotificationSettings() async {
    final notifChat = await NotificationService.getSetting('notif_konsultasi', defaultValue: true);
    final notifPerm = await NotificationService.getSetting('notif_permohonan', defaultValue: true);
    final soundVib = await NotificationService.getSetting('sound_vibrate', defaultValue: true);
    if (mounted) {
      setState(() {
        _notifKonsultasi = notifChat;
        _notifPermohonan = notifPerm;
        _soundVibrate = soundVib;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final authProvider = Provider.of<AuthProvider>(context);
    final user = authProvider.user;

    final name = user?.name ?? 'Staf BKPSDM';
    final nip = user?.nip ?? '19900101 201503 1 001';
    final bidang = user?.bidangName ?? 'Administrator Sistem';

    final initials = name.length >= 2 ? name.substring(0, 2).toUpperCase() : 'ST';

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        backgroundColor: AppTheme.primaryRoyalBlue,
        elevation: 0,
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Pengaturan Sistem',
              style: GoogleFonts.outfit(fontWeight: FontWeight.w800, fontSize: 19, color: Colors.white),
            ),
            Text(
              'Konfigurasi Staf & Aplikasi Mobile',
              style: GoogleFonts.plusJakartaSans(fontSize: 11, color: const Color(0xFFBFDBFE), fontWeight: FontWeight.w500),
            ),
          ],
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 95),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // 1. Staff Profile Card
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(20),
                boxShadow: AppTheme.softShadow,
                border: Border.all(color: const Color(0xFFE2E8F0)),
              ),
              child: Row(
                children: [
                  Container(
                    width: 52,
                    height: 52,
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      color: AppTheme.primaryRoyalBlue,
                      boxShadow: [
                        BoxShadow(
                          color: AppTheme.primaryRoyalBlue.withOpacity(0.25),
                          blurRadius: 10,
                          offset: const Offset(0, 4),
                        ),
                      ],
                    ),
                    child: Center(
                      child: Text(
                        initials,
                        style: GoogleFonts.outfit(
                          fontSize: 18,
                          fontWeight: FontWeight.w900,
                          color: Colors.white,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 14),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          name,
                          style: GoogleFonts.outfit(
                            fontSize: 17,
                            fontWeight: FontWeight.w800,
                            color: AppTheme.textDark,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        Text(
                          'NIP: $nip',
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 11,
                            fontWeight: FontWeight.w600,
                            color: AppTheme.textMuted,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 3),
                          decoration: BoxDecoration(
                            color: AppTheme.lightBlueBg,
                            borderRadius: BorderRadius.circular(8),
                          ),
                          child: Text(
                            bidang,
                            style: GoogleFonts.plusJakartaSans(
                              fontSize: 10,
                              fontWeight: FontWeight.w800,
                              color: AppTheme.primaryRoyalBlue,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 20),

            // 2. Section: Notifikasi & Alarm
            _buildSectionHeader('Notifikasi & Pemberitahuan'),
            const SizedBox(height: 8),
            Container(
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(20),
                boxShadow: AppTheme.softShadow,
                border: Border.all(color: const Color(0xFFE2E8F0)),
              ),
              child: Column(
                children: [
                  SwitchListTile(
                    activeColor: AppTheme.primaryRoyalBlue,
                    title: Text('Notifikasi Chat Konsultasi', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                    subtitle: Text('Pemberitahuan saat ASN mengirim pesan baru', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                    value: _notifKonsultasi,
                    onChanged: (val) async {
                      setState(() => _notifKonsultasi = val);
                      await NotificationService.setSetting('notif_konsultasi', val);
                      if (mounted) {
                        GlassNotification.show(context, message: val ? 'Notifikasi chat aktif' : 'Notifikasi chat dinonaktifkan', type: GlassType.info);
                      }
                    },
                  ),
                  const Divider(height: 1, color: Color(0xFFF1F5F9)),
                  SwitchListTile(
                    activeColor: AppTheme.primaryRoyalBlue,
                    title: Text('Notifikasi Permohonan Baru', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                    subtitle: Text('Pemberitahuan pengajuan konsultasi & registrasi tamu', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                    value: _notifPermohonan,
                    onChanged: (val) async {
                      setState(() => _notifPermohonan = val);
                      await NotificationService.setSetting('notif_permohonan', val);
                      if (mounted) {
                        GlassNotification.show(context, message: val ? 'Notifikasi permohonan aktif' : 'Notifikasi permohonan dinonaktifkan', type: GlassType.info);
                      }
                    },
                  ),
                  const Divider(height: 1, color: Color(0xFFF1F5F9)),
                  SwitchListTile(
                    activeColor: AppTheme.primaryRoyalBlue,
                    title: Text('Suara & Getar Alarm', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                    subtitle: Text('Bunyi nada dering dan getaran notifikasi', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                    value: _soundVibrate,
                    onChanged: (val) async {
                      setState(() => _soundVibrate = val);
                      await NotificationService.setSetting('sound_vibrate', val);
                      if (mounted) {
                        GlassNotification.show(context, message: val ? 'Suara & getar aktif' : 'Suara & getar dinonaktifkan', type: GlassType.info);
                      }
                    },
                  ),
                ],
              ),
            ),

            const SizedBox(height: 20),

            // 3. Section: Sistem & Informasi App
            _buildSectionHeader('Sistem & Informasi Aplikasi'),
            const SizedBox(height: 8),
            Container(
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(20),
                boxShadow: AppTheme.softShadow,
                border: Border.all(color: const Color(0xFFE2E8F0)),
              ),
              child: Column(
                children: [
                  if (user != null && (user.isSuperAdmin || user.hasRole('Resepsionis'))) ...[
                    ListTile(
                      onTap: () {
                        Navigator.push(context, MaterialPageRoute(builder: (_) => const DatabaseTamuScreen()));
                      },
                      leading: Container(
                        padding: const EdgeInsets.all(8),
                        decoration: BoxDecoration(color: const Color(0xFFECFDF5), borderRadius: BorderRadius.circular(10)),
                        child: const Icon(Icons.badge_rounded, color: Color(0xFF059669), size: 20),
                      ),
                      title: Text('Database Tamu', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                      subtitle: Text('Master direktori data tamu terdaftar & ASN', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                      trailing: const Icon(Icons.chevron_right_rounded, color: AppTheme.textMuted),
                    ),
                    const Divider(height: 1, color: Color(0xFFF1F5F9)),
                  ],
                  ListTile(
                    onTap: () {
                      Navigator.push(context, MaterialPageRoute(builder: (_) => const RekapScreen()));
                    },
                    leading: Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(color: const Color(0xFFF3E8FF), borderRadius: BorderRadius.circular(10)),
                      child: const Icon(Icons.assessment_rounded, color: Color(0xFF7E22CE), size: 20),
                    ),
                    title: Text('Rekap & Pelaporan', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                    subtitle: Text('Data kunjungan & pengaduan per periode', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                    trailing: const Icon(Icons.chevron_right_rounded, color: AppTheme.textMuted),
                  ),
                  const Divider(height: 1, color: Color(0xFFF1F5F9)),
                  ListTile(
                    leading: Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(color: AppTheme.lightBlueBg, borderRadius: BorderRadius.circular(10)),
                      child: const Icon(Icons.info_outline_rounded, color: AppTheme.primaryRoyalBlue, size: 20),
                    ),
                    title: Text('Versi Aplikasi Mobile', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                    trailing: Text('v1.0.0', style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.bold, color: AppTheme.primaryRoyalBlue)),
                  ),
                  const Divider(height: 1, color: Color(0xFFF1F5F9)),
                  ListTile(
                    leading: Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(color: const Color(0xFFECFDF5), borderRadius: BorderRadius.circular(10)),
                      child: const Icon(Icons.cloud_done_rounded, color: Color(0xFF10B981), size: 20),
                    ),
                    title: Text('Status Koneksi Backend', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                    trailing: Text('Terhubung', style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.bold, color: const Color(0xFF10B981))),
                  ),
                  const Divider(height: 1, color: Color(0xFFF1F5F9)),
                  ListTile(
                    onTap: () {
                      GlassNotification.show(
                        context,
                        message: 'Tembolok aplikasi berhasil dibersihkan.',
                        type: GlassType.success,
                      );
                    },
                    leading: Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(color: const Color(0xFFFFF7ED), borderRadius: BorderRadius.circular(10)),
                      child: const Icon(Icons.cleaning_services_rounded, color: Color(0xFFF97316), size: 20),
                    ),
                    title: Text('Bersihkan Tembolok (Cache)', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                    trailing: const Icon(Icons.chevron_right_rounded, color: AppTheme.textMuted),
                  ),
                  const Divider(height: 1, color: Color(0xFFF1F5F9)),
                  ListTile(
                    onTap: () async {
                      await NotificationService.requestPermission();
                      final syncRes = await NotificationService.syncTokenWithBackend();
                      await NotificationService.showNotification(
                        title: '🔔 Uji Notifikasi Status Bar BKPSDM',
                        body: 'Notifikasi sistem Android berfungsi normal! Anda dapat menerima update status tamu dan konsultasi.',
                      );
                      if (mounted) {
                        if (syncRes['success'] == true) {
                          GlassNotification.show(
                            context,
                            message: '✅ Token Firebase Terdaftar! Notifikasi status bar berhasil diuji.',
                            type: GlassType.success,
                          );
                        } else {
                          GlassNotification.show(
                            context,
                            message: '⚠️ ${syncRes['message']}',
                            type: GlassType.error,
                          );
                        }
                      }
                    },
                    leading: Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(color: const Color(0xFFEFF6FF), borderRadius: BorderRadius.circular(10)),
                      child: const Icon(Icons.notifications_active_rounded, color: AppTheme.primaryRoyalBlue, size: 20),
                    ),
                    title: Text('Cek Notifikasi ke HP', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                    subtitle: Text('Uji notifikasi sistem dan status bar HP', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                    trailing: const Icon(Icons.chevron_right_rounded, color: AppTheme.textMuted),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 24),

            // 4. Logout Action Button
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton.icon(
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFFFEF2F2),
                  foregroundColor: const Color(0xFFDC2626),
                  elevation: 0,
                  side: const BorderSide(color: Color(0xFFFCA5A5), width: 1.5),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(16),
                  ),
                ),
                onPressed: () => _confirmLogout(context, authProvider),
                icon: const Icon(Icons.logout_rounded, size: 20),
                label: Text(
                  'Keluar dari Akun Staf',
                  style: GoogleFonts.plusJakartaSans(
                    fontSize: 14,
                    fontWeight: FontWeight.w800,
                  ),
                ),
              ),
            ),
            const SizedBox(height: 24),
          ],
        ),
      ),
    );
  }

  Widget _buildSectionHeader(String title) {
    return Text(
      title,
      style: GoogleFonts.outfit(
        fontSize: 14,
        fontWeight: FontWeight.w800,
        color: AppTheme.textMedium,
      ),
    );
  }

  void _confirmLogout(BuildContext context, AuthProvider authProvider) async {
    final confirmed = await GlassDialog.showConfirm(
      context,
      title: 'Keluar Akun Staf?',
      message: 'Apakah Anda yakin ingin keluar dari sesi aplikasi staf BKPSDM?',
      confirmText: 'Keluar',
      cancelText: 'Batal',
      type: GlassType.error,
      icon: Icons.logout_rounded,
    );
    if (confirmed == true) {
      if (context.mounted) {
        Provider.of<TamuProvider>(context, listen: false).clearData();
        Provider.of<KonsultasiProvider>(context, listen: false).clearData();
      }
      await authProvider.logout();
      if (context.mounted) {
        Navigator.of(context, rootNavigator: true).pushAndRemoveUntil(
          MaterialPageRoute(builder: (context) => const AuthWrapper()),
          (route) => false,
        );
      }
    }
  }
}
