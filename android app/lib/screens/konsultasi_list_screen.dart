import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import '../models/konsultasi_model.dart';
import '../providers/konsultasi_provider.dart';
import '../providers/auth_provider.dart';
import '../theme/app_theme.dart';
import '../widgets/glass_notification.dart';
import 'chat_room_screen.dart';

class KonsultasiListScreen extends StatefulWidget {
  const KonsultasiListScreen({super.key});

  @override
  State<KonsultasiListScreen> createState() => _KonsultasiListScreenState();
}

class _KonsultasiListScreenState extends State<KonsultasiListScreen> {
  final _searchController = TextEditingController();
  String _selectedStatus = 'all';

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      Provider.of<KonsultasiProvider>(context, listen: false).fetchDashboardStats();
      Provider.of<KonsultasiProvider>(context, listen: false).fetchKonsultasi(status: _selectedStatus);
    });
  }

  void _onStatusChanged(String status) {
    setState(() => _selectedStatus = status);
    final prov = Provider.of<KonsultasiProvider>(context, listen: false);
    prov.fetchKonsultasi(
      status: status,
      scope: prov.activeScope,
      search: _searchController.text,
    );
  }

  void _onScopeChanged(String scope) {
    final prov = Provider.of<KonsultasiProvider>(context, listen: false);
    prov.fetchKonsultasi(
      status: _selectedStatus,
      scope: scope,
      search: _searchController.text,
    );
  }

  @override
  Widget build(BuildContext context) {
    final konsultasiProvider = Provider.of<KonsultasiProvider>(context);
    final authProvider = Provider.of<AuthProvider>(context);
    final user = authProvider.user;
    final roles = user?.roles.map((r) => r.toLowerCase()).toList() ?? [];
    final isAdminBidang = roles.contains('admin bidang');
    final isSuperAdmin = user?.isSuperAdmin == true || roles.contains('super admin') || roles.contains('kepala bkpsdm');
    final canViewTeam = isAdminBidang || isSuperAdmin;

    final stats = konsultasiProvider.stats;
    final subCount = (stats['konsultasi_submitted'] ?? 0) as int;
    final chatCount = (stats['konsultasi_in_chat'] ?? 0) as int;
    final schedCount = (stats['konsultasi_scheduled'] ?? 0) as int;
    final trfCount = (stats['konsultasi_transferred'] ?? 0) as int;
    final closedCount = (stats['konsultasi_closed'] ?? 0) as int;
    final totalCount = (stats['konsultasi_all'] ?? (subCount + chatCount + schedCount + trfCount + closedCount)) as int;

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: AppTheme.primaryRoyalBlue,
        elevation: 0,
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Konsultasi Online',
              style: GoogleFonts.outfit(fontWeight: FontWeight.w800, fontSize: 19, color: Colors.white),
            ),
            Text(
              'Workspace Pesan & Layanan ASN',
              style: GoogleFonts.plusJakartaSans(fontSize: 11, color: const Color(0xFFBFDBFE), fontWeight: FontWeight.w500),
            ),
          ],
        ),
        bottom: canViewTeam
            ? PreferredSize(
                preferredSize: const Size.fromHeight(48),
                child: Container(
                  color: AppTheme.primaryRoyalBlue,
                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
                  child: Container(
                    padding: const EdgeInsets.all(3),
                    decoration: BoxDecoration(
                      color: Colors.black.withOpacity(0.18),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Row(
                      children: [
                        Expanded(
                          child: _buildScopeButton(
                            scope: 'my',
                            label: 'Tugas Saya',
                            icon: Icons.person_rounded,
                            isSelected: konsultasiProvider.activeScope == 'my',
                          ),
                        ),
                        if (isAdminBidang && !isSuperAdmin)
                          Expanded(
                            child: _buildScopeButton(
                              scope: 'bidang',
                              label: 'Staf Bidang',
                              icon: Icons.groups_rounded,
                              isSelected: konsultasiProvider.activeScope == 'bidang',
                            ),
                          ),
                        if (isSuperAdmin)
                          Expanded(
                            child: _buildScopeButton(
                              scope: 'all',
                              label: 'Semua Bidang',
                              icon: Icons.public_rounded,
                              isSelected: konsultasiProvider.activeScope == 'all',
                            ),
                          ),
                      ],
                    ),
                  ),
                ),
              )
            : null,
      ),
      body: Column(
        children: [
          // Filter Tabs Horizontal Scroll Pill Bar
          Container(
            color: AppTheme.primaryRoyalBlue,
            padding: const EdgeInsets.only(bottom: 12, top: 6),
            child: SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 14),
              child: Row(
                children: [
                  _buildTelegramFilterTab('all', 'Semua', totalCount),
                  _buildTelegramFilterTab('submitted', 'Permohonan Baru', subCount),
                  _buildTelegramFilterTab('in_chat', 'Chat Aktif', chatCount),
                  _buildTelegramFilterTab('scheduled', 'Terjadwal', schedCount),
                  _buildTelegramFilterTab('transferred', 'Dialihkan', (stats['konsultasi_transferred'] ?? 0) as int),
                  _buildTelegramFilterTab('closed', 'Selesai', closedCount),
                ],
              ),
            ),
          ),

          // Telegram Search Field Box
          Container(
            color: Colors.white,
            padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 10.0),
            child: TextField(
              controller: _searchController,
              style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w600),
              decoration: InputDecoration(
                hintText: 'Cari tiket, pemohon, atau subjek pesan...',
                hintStyle: GoogleFonts.plusJakartaSans(color: AppTheme.textLight, fontSize: 13),
                prefixIcon: const Icon(Icons.search_rounded, color: AppTheme.primaryRoyalBlue, size: 20),
                contentPadding: const EdgeInsets.symmetric(vertical: 10, horizontal: 16),
                fillColor: const Color(0xFFF8FAFC),
                filled: true,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(24),
                  borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
                ),
                enabledBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(24),
                  borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
                ),
                focusedBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(24),
                  borderSide: const BorderSide(color: AppTheme.primaryRoyalBlue, width: 1.5),
                ),
                suffixIcon: _searchController.text.isNotEmpty
                    ? IconButton(
                        icon: const Icon(Icons.clear_rounded, color: AppTheme.textMuted, size: 18),
                        onPressed: () {
                          _searchController.clear();
                          konsultasiProvider.fetchKonsultasi(status: _selectedStatus);
                        },
                      )
                    : null,
              ),
              onSubmitted: (val) {
                konsultasiProvider.fetchKonsultasi(status: _selectedStatus, search: val);
              },
            ),
          ),
          const Divider(height: 1, color: Color(0xFFF1F5F9)),

          // Telegram Style Chat List
          Expanded(
            child: RefreshIndicator(
              color: AppTheme.primaryRoyalBlue,
              onRefresh: () => konsultasiProvider.fetchKonsultasi(status: _selectedStatus, search: _searchController.text),
              child: konsultasiProvider.isLoadingList
                  ? const Center(child: CircularProgressIndicator(color: AppTheme.primaryRoyalBlue))
                  : konsultasiProvider.konsultasiList.isEmpty
                      ? Center(
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Container(
                                padding: const EdgeInsets.all(16),
                                decoration: const BoxDecoration(
                                  color: AppTheme.lightBlueBg,
                                  shape: BoxShape.circle,
                                ),
                                child: const Icon(Icons.forum_outlined, size: 40, color: AppTheme.primaryRoyalBlue),
                              ),
                              const SizedBox(height: 12),
                              Text(
                                'Tidak ada pesan konsultasi',
                                style: GoogleFonts.outfit(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w700,
                                  color: AppTheme.textDark,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                'Daftar percakapan akan muncul di sini',
                                style: GoogleFonts.plusJakartaSans(
                                  fontSize: 12,
                                  color: AppTheme.textMuted,
                                ),
                              ),
                            ],
                          ),
                        )
                      : ListView.separated(
                          padding: const EdgeInsets.only(bottom: 95),
                          itemCount: konsultasiProvider.konsultasiList.length,
                          separatorBuilder: (ctx, idx) => const Divider(height: 1, indent: 76, endIndent: 16, color: Color(0xFFF1F5F9)),
                          itemBuilder: (ctx, idx) {
                            final item = konsultasiProvider.konsultasiList[idx];
                            return TelegramChatTile(item: item);
                          },
                        ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildScopeButton({
    required String scope,
    required String label,
    required IconData icon,
    required bool isSelected,
  }) {
    return InkWell(
      onTap: () => _onScopeChanged(scope),
      borderRadius: BorderRadius.circular(10),
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        padding: const EdgeInsets.symmetric(vertical: 8),
        decoration: BoxDecoration(
          color: isSelected ? Colors.white : Colors.transparent,
          borderRadius: BorderRadius.circular(10),
          boxShadow: isSelected
              ? [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.12),
                    blurRadius: 4,
                    offset: const Offset(0, 1),
                  ),
                ]
              : null,
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(
              icon,
              size: 14,
              color: isSelected ? AppTheme.primaryRoyalBlue : Colors.white,
            ),
            const SizedBox(width: 5),
            Text(
              label,
              style: GoogleFonts.plusJakartaSans(
                color: isSelected ? AppTheme.primaryRoyalBlue : Colors.white,
                fontWeight: isSelected ? FontWeight.w800 : FontWeight.w600,
                fontSize: 12,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTelegramFilterTab(String value, String label, int count) {
    final isSelected = _selectedStatus == value;
    return Padding(
      padding: const EdgeInsets.only(right: 6),
      child: InkWell(
        onTap: () => _onStatusChanged(value),
        borderRadius: BorderRadius.circular(20),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 200),
          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
          decoration: BoxDecoration(
            color: isSelected ? Colors.white : Colors.white.withOpacity(0.15),
            borderRadius: BorderRadius.circular(20),
            border: Border.all(
              color: isSelected ? Colors.white : Colors.white.withOpacity(0.2),
            ),
          ),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              Text(
                label,
                style: GoogleFonts.plusJakartaSans(
                  color: isSelected ? AppTheme.primaryRoyalBlue : Colors.white,
                  fontWeight: isSelected ? FontWeight.w800 : FontWeight.w600,
                  fontSize: 12,
                ),
              ),
              const SizedBox(width: 6),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                decoration: BoxDecoration(
                  color: isSelected ? AppTheme.primaryRoyalBlue : Colors.white.withOpacity(0.25),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Text(
                  '$count',
                  style: GoogleFonts.plusJakartaSans(
                    color: Colors.white,
                    fontWeight: FontWeight.w900,
                    fontSize: 10,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// Telegram-Style Chat Tile Component
class TelegramChatTile extends StatelessWidget {
  final KonsultasiModel item;
  const TelegramChatTile({super.key, required this.item});

  String _getInitials(String name) {
    if (name.isEmpty) return 'AS';
    final parts = name.trim().split(' ');
    if (parts.length >= 2) {
      return '${parts[0][0]}${parts[1][0]}'.toUpperCase();
    }
    return name.substring(0, name.length >= 2 ? 2 : 1).toUpperCase();
  }

  String _formatDate(String isoString) {
    try {
      final date = DateTime.parse(isoString);
      final now = DateTime.now();
      if (date.year == now.year && date.month == now.month && date.day == now.day) {
        return '${date.hour.toString().padLeft(2, '0')}:${date.minute.toString().padLeft(2, '0')}';
      }
      return '${date.day.toString().padLeft(2, '0')}/${date.month.toString().padLeft(2, '0')}';
    } catch (_) {
      return isoString.split('T')[0];
    }
  }

  Widget _buildTelegramBadge() {
    switch (item.status) {
      case 'in_chat':
        return Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
          decoration: BoxDecoration(
            color: AppTheme.primaryRoyalBlue,
            borderRadius: BorderRadius.circular(10),
          ),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.chat_bubble_rounded, size: 10, color: Colors.white),
              const SizedBox(width: 4),
              Text(
                'Chat Aktif',
                style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.bold, color: Colors.white),
              ),
            ],
          ),
        );
      case 'submitted':
        return Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
          decoration: BoxDecoration(
            color: const Color(0xFFEFF6FF),
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: const Color(0xFFBFDBFE)),
          ),
          child: Text(
            'Baru',
            style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.bold, color: AppTheme.primaryRoyalBlue),
          ),
        );
      case 'scheduled_gmeet':
      case 'scheduled_office':
        return Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
          decoration: BoxDecoration(
            color: const Color(0xFFF0F7FF),
            borderRadius: BorderRadius.circular(10),
          ),
          child: Text(
            'Terjadwal',
            style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.bold, color: const Color(0xFF1E3B8A)),
          ),
        );
      case 'transferred':
        return Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
          decoration: BoxDecoration(
            color: const Color(0xFFFFF7ED),
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: const Color(0xFFFDBA74)),
          ),
          child: Text(
            'Dialihkan',
            style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.bold, color: const Color(0xFFEA580C)),
          ),
        );
      case 'closed':
        return Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
          decoration: BoxDecoration(
            color: const Color(0xFFF8FAFC),
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: const Color(0xFFE2E8F0)),
          ),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.done_all_rounded, size: 12, color: AppTheme.primaryRoyalBlue),
              const SizedBox(width: 3),
              Text(
                'Selesai',
                style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.bold, color: AppTheme.textMedium),
              ),
            ],
          ),
        );
      default:
        return Container();
    }
  }

  Widget _buildPicChip(BuildContext context) {
    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final user = authProvider.user;

    if (item.staffId == user?.id) {
      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
        decoration: BoxDecoration(
          color: const Color(0xFFEFF6FF),
          borderRadius: BorderRadius.circular(6),
          border: Border.all(color: const Color(0xFFBFDBFE)),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(Icons.person_rounded, size: 10, color: AppTheme.primaryRoyalBlue),
            const SizedBox(width: 3),
            Text(
              'Ditangani Saya',
              style: GoogleFonts.plusJakartaSans(
                fontSize: 10,
                fontWeight: FontWeight.w700,
                color: AppTheme.primaryRoyalBlue,
              ),
            ),
          ],
        ),
      );
    } else if (item.staffName != null && item.staffName!.isNotEmpty) {
      return Container(
        constraints: const BoxConstraints(maxWidth: 135),
        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
        decoration: BoxDecoration(
          color: const Color(0xFFFAF5FF),
          borderRadius: BorderRadius.circular(6),
          border: Border.all(color: const Color(0xFFE9D5FF)),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(Icons.badge_rounded, size: 10, color: Color(0xFF7E22CE)),
            const SizedBox(width: 3),
            Flexible(
              child: Text(
                'PIC: ${item.staffName}',
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 10,
                  fontWeight: FontWeight.w700,
                  color: const Color(0xFF7E22CE),
                ),
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
              ),
            ),
          ],
        ),
      );
    } else {
      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
        decoration: BoxDecoration(
          color: const Color(0xFFFFFBEB),
          borderRadius: BorderRadius.circular(6),
          border: Border.all(color: const Color(0xFFFDE68A)),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(Icons.warning_amber_rounded, size: 10, color: Color(0xFFD97706)),
            const SizedBox(width: 3),
            Text(
              'Belum Ada PIC',
              style: GoogleFonts.plusJakartaSans(
                fontSize: 10,
                fontWeight: FontWeight.w700,
                color: const Color(0xFFD97706),
              ),
            ),
          ],
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final initials = _getInitials(item.namaPemohon);
    final isChatActive = item.status == 'in_chat';

    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final user = authProvider.user;
    final roles = user?.roles.map((r) => r.toLowerCase()).toList() ?? [];
    final isResepsionisOnly = roles.contains('resepsionis') && !user!.isSuperAdmin && !roles.contains('super admin');

    return InkWell(
      onTap: () {
        if (isResepsionisOnly) {
          GlassNotification.show(
            context,
            message: '🔒 Akses Terbatas: Role Resepsionis hanya dapat melihat daftar permohonan. Ruang percakapan rahasia hanya untuk Staf/Admin Bidang.',
            type: GlassType.warning,
          );
          return;
        }

        Navigator.push(
          context,
          MaterialPageRoute(
            builder: (ctx) => ChatRoomScreen(konsultasiId: item.id),
          ),
        ).then((result) {
          if (context.mounted) {
            if (result is Map && result['transferred'] == true) {
              GlassNotification.show(
                context,
                message: result['message'] ?? 'Penanganan konsultasi berhasil dialihkan.',
                type: GlassType.success,
              );
            }
            Provider.of<KonsultasiProvider>(context, listen: false).fetchKonsultasi();
          }
        });
      },
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 12.0),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.center,
          children: [
            // Telegram Circular Avatar Container with Initial Badges
            Stack(
              children: [
                Container(
                  width: 50,
                  height: 50,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    gradient: LinearGradient(
                      colors: isChatActive
                          ? [AppTheme.primaryRoyalBlue, const Color(0xFF3B82F6)]
                          : [const Color(0xFF1E3B8A), AppTheme.primaryRoyalBlue],
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                    ),
                    boxShadow: [
                      BoxShadow(
                        color: AppTheme.primaryRoyalBlue.withOpacity(0.2),
                        blurRadius: 8,
                        offset: const Offset(0, 3),
                      ),
                    ],
                  ),
                  child: Center(
                    child: Text(
                      initials,
                      style: GoogleFonts.outfit(
                        color: Colors.white,
                        fontWeight: FontWeight.w800,
                        fontSize: 17,
                      ),
                    ),
                  ),
                ),
                if (isChatActive)
                  Positioned(
                    right: 0,
                    bottom: 0,
                    child: Container(
                      width: 14,
                      height: 14,
                      decoration: BoxDecoration(
                        color: const Color(0xFF34D399),
                        shape: BoxShape.circle,
                        border: Border.all(color: Colors.white, width: 2),
                      ),
                    ),
                  ),
              ],
            ),
            const SizedBox(width: 14),

            // Telegram Middle Chat Info Column
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Row 1: Nama Pemohon & Status Badge
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Text(
                          item.namaPemohon,
                          style: GoogleFonts.outfit(
                            fontSize: 15,
                            fontWeight: FontWeight.w800,
                            color: AppTheme.textDark,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                      const SizedBox(width: 8),
                      _buildTelegramBadge(),
                    ],
                  ),
                  const SizedBox(height: 2),

                  // Row 2: Subjek Topik Permohonan & Kode Tiket
                  Text.rich(
                    TextSpan(
                      children: [
                        TextSpan(
                          text: '${item.kodeTiket} • ',
                          style: GoogleFonts.firaCode(
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                            color: AppTheme.primaryRoyalBlue,
                          ),
                        ),
                        TextSpan(
                          text: item.judul,
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 13,
                            fontWeight: FontWeight.w700,
                            color: isChatActive ? AppTheme.primaryRoyalBlue : AppTheme.textDark,
                          ),
                        ),
                      ],
                    ),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 4),

                  // Row 3: PIC Penanggung Jawab & Bidang Tag
                  Row(
                    children: [
                      _buildPicChip(context),
                      if (item.bidangName != null && item.bidangName!.isNotEmpty) ...[
                        const SizedBox(width: 6),
                        Flexible(
                          child: Container(
                            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                            decoration: BoxDecoration(
                              color: const Color(0xFFF1F5F9),
                              borderRadius: BorderRadius.circular(6),
                            ),
                            child: Text(
                              item.bidangName!,
                              style: GoogleFonts.plusJakartaSans(
                                fontSize: 9,
                                fontWeight: FontWeight.w600,
                                color: AppTheme.textMuted,
                              ),
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                        ),
                      ],
                    ],
                  ),
                  const SizedBox(height: 4),

                  // Row 4: Telegram Last Message Snippet & Timestamp
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Text(
                          isResepsionisOnly
                              ? (item.kategoriName ?? 'Konsultasi Online')
                              : (item.lastMessageText != null && item.lastMessageText!.isNotEmpty
                                  ? item.lastMessageText!
                                  : (item.kategoriName ?? 'Konsultasi Online')),
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 12,
                            color: isResepsionisOnly ? AppTheme.textMuted : (item.lastMessageText != null ? AppTheme.textMedium : AppTheme.textLight),
                            fontWeight: isResepsionisOnly ? FontWeight.w500 : (item.lastMessageText != null ? FontWeight.w600 : FontWeight.w500),
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                      const SizedBox(width: 8),
                      Text(
                        _formatDate(item.createdAt),
                        style: GoogleFonts.plusJakartaSans(
                          fontSize: 11,
                          fontWeight: FontWeight.w600,
                          color: AppTheme.textLight,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// Keep ConsultationCardTile backward compatible for Dashboard Screen
class ConsultationCardTile extends StatelessWidget {
  final KonsultasiModel item;
  const ConsultationCardTile({super.key, required this.item});

  @override
  Widget build(BuildContext context) {
    return TelegramChatTile(item: item);
  }
}
