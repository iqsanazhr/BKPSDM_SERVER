import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import '../providers/auth_provider.dart';
import '../providers/tamu_provider.dart';
import '../services/api_service.dart';
import '../theme/app_theme.dart';
import '../widgets/glass_notification.dart';
import 'create_kunjungan_screen.dart';

class TamuListScreen extends StatefulWidget {
  const TamuListScreen({super.key});

  @override
  State<TamuListScreen> createState() => _TamuListScreenState();
}

class _TamuListScreenState extends State<TamuListScreen> {
  final _searchController = TextEditingController();
  String _selectedFilter = 'today';

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      Provider.of<TamuProvider>(context, listen: false).fetchTamu(filter: _selectedFilter);
    });
  }

  void _onFilterChanged(String filter) {
    setState(() => _selectedFilter = filter);
    Provider.of<TamuProvider>(context, listen: false).fetchTamu(
      filter: filter,
      search: _searchController.text,
    );
  }

  void _showCheckoutSheet(Map<String, dynamic> item) {
    final appointmentId = item['id'] as int;
    final tamuInfo = (item['tamu'] is Map) ? Map<String, dynamic>.from(item['tamu']) : {};
    final namaTamu = tamuInfo['nama']?.toString() ?? 'Tamu';

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => _CheckoutModalSheet(
        appointmentId: appointmentId,
        namaTamu: namaTamu,
        onSuccess: () {
          Provider.of<TamuProvider>(context, listen: false).fetchTamu(
            filter: _selectedFilter,
            search: _searchController.text,
          );
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final tamuProvider = Provider.of<TamuProvider>(context);
    final authProvider = Provider.of<AuthProvider>(context);
    final user = authProvider.user;

    final bool canManageCheckinout = user != null &&
        (user.isSuperAdmin || user.roles.contains('Resepsionis') || user.roles.contains('Super Admin'));

    final stats = tamuProvider.stats;

    final todayCount = (stats['today'] ?? 0) as int;
    final terlewatCount = (stats['terlewat'] ?? 0) as int;
    final allCount = (stats['all'] ?? 0) as int;

    return Scaffold(
      backgroundColor: Colors.white,
      floatingActionButton: canManageCheckinout
          ? Padding(
              padding: const EdgeInsets.only(bottom: 75.0),
              child: FloatingActionButton.extended(
                onPressed: () async {
                  final result = await Navigator.push(
                    context,
                    MaterialPageRoute(builder: (context) => const CreateKunjunganScreen()),
                  );
                  if (result == true) {
                    tamuProvider.fetchTamu(filter: _selectedFilter, search: _searchController.text);
                  }
                },
                backgroundColor: AppTheme.primaryRoyalBlue,
                elevation: 6,
                icon: const Icon(Icons.add_rounded, color: Colors.white),
                label: Text('Kunjungan', style: GoogleFonts.plusJakartaSans(fontWeight: FontWeight.w700, color: Colors.white)),
              ),
            )
          : null,
      appBar: AppBar(
        backgroundColor: AppTheme.primaryRoyalBlue,
        elevation: 0,
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Buku Tamu Digital',
              style: GoogleFonts.outfit(fontWeight: FontWeight.w800, fontSize: 19, color: Colors.white),
            ),
            Text(
              'Direktori Kunjungan & Registrasi Tamu',
              style: GoogleFonts.plusJakartaSans(fontSize: 11, color: const Color(0xFFBFDBFE), fontWeight: FontWeight.w500),
            ),
          ],
        ),
      ),
      body: Column(
        children: [
          // Filter Tabs Horizontal Scroll Bar (Hari Ini, Terlewat, Semua)
          Container(
            color: AppTheme.primaryRoyalBlue,
            padding: const EdgeInsets.only(bottom: 12, top: 4),
            child: SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 14),
              child: Row(
                children: [
                  _buildFilterPill('today', 'Hari Ini', todayCount),
                  _buildFilterPill('terlewat', 'Terlewat', terlewatCount, isAlert: terlewatCount > 0),
                  _buildFilterPill('all', 'Semua Kunjungan', allCount),
                ],
              ),
            ),
          ),

          // Search Field
          Container(
            color: Colors.white,
            padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 10.0),
            child: TextField(
              controller: _searchController,
              style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w600),
              decoration: InputDecoration(
                hintText: 'Cari nama tamu, instansi, atau nomor tiket...',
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
                          tamuProvider.fetchTamu(filter: _selectedFilter);
                        },
                      )
                    : null,
              ),
              onSubmitted: (val) {
                tamuProvider.fetchTamu(filter: _selectedFilter, search: val);
              },
            ),
          ),
          const Divider(height: 1, color: Color(0xFFF1F5F9)),

          // List Data Buku Tamu
          Expanded(
            child: RefreshIndicator(
              color: AppTheme.primaryRoyalBlue,
              onRefresh: () => tamuProvider.fetchTamu(filter: _selectedFilter, search: _searchController.text),
              child: tamuProvider.isLoading
                  ? const Center(child: CircularProgressIndicator(color: AppTheme.primaryRoyalBlue))
                  : tamuProvider.tamuList.isEmpty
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
                                child: const Icon(Icons.menu_book_outlined, size: 40, color: AppTheme.primaryRoyalBlue),
                              ),
                              const SizedBox(height: 12),
                              Text(
                                _selectedFilter == 'today'
                                    ? 'Tidak ada kunjungan hari ini'
                                    : _selectedFilter == 'terlewat'
                                        ? 'Tidak ada agenda terlewat'
                                        : 'Tidak ada data buku tamu',
                                style: GoogleFonts.outfit(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w700,
                                  color: AppTheme.textDark,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                'Data registrasi kunjungan akan tampil di sini',
                                style: GoogleFonts.plusJakartaSans(
                                  fontSize: 12,
                                  color: AppTheme.textMuted,
                                ),
                              ),
                            ],
                          ),
                        )
                      : ListView.builder(
                          padding: const EdgeInsets.fromLTRB(16, 12, 16, 95),
                          itemCount: tamuProvider.tamuList.length,
                          itemBuilder: (ctx, idx) {
                            final item = tamuProvider.tamuList[idx];
                            return _buildTamuTile(item, canManageCheckinout);
                          },
                        ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildFilterPill(String val, String label, int count, {bool isAlert = false}) {
    final isSelected = _selectedFilter == val;
    return Padding(
      padding: const EdgeInsets.only(right: 6),
      child: InkWell(
        onTap: () => _onFilterChanged(val),
        borderRadius: BorderRadius.circular(20),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 200),
          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
          decoration: BoxDecoration(
            color: isSelected
                ? Colors.white
                : isAlert
                    ? const Color(0xFFEF4444).withOpacity(0.3)
                    : Colors.white.withOpacity(0.15),
            borderRadius: BorderRadius.circular(20),
            border: Border.all(
              color: isSelected
                  ? Colors.white
                  : isAlert
                      ? const Color(0xFFFCA5A5)
                      : Colors.white.withOpacity(0.2),
            ),
          ),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              Text(
                label,
                style: GoogleFonts.plusJakartaSans(
                  color: isSelected
                      ? AppTheme.primaryRoyalBlue
                      : isAlert
                          ? Colors.white
                          : Colors.white,
                  fontWeight: isSelected ? FontWeight.w800 : FontWeight.w600,
                  fontSize: 12,
                ),
              ),
              const SizedBox(width: 6),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                decoration: BoxDecoration(
                  color: isSelected
                      ? AppTheme.primaryRoyalBlue
                      : isAlert
                          ? const Color(0xFFDC2626)
                          : Colors.white.withOpacity(0.25),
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

  Widget _buildTamuTile(dynamic rawItem, bool canManageCheckinout) {
    final Map<String, dynamic> item = rawItem is Map ? Map<String, dynamic>.from(rawItem) : {};
    final Map<String, dynamic> tamuInfo = (item['tamu'] is Map) ? Map<String, dynamic>.from(item['tamu']) : {};
    final Map<String, dynamic> bidangInfo = (item['bidang_tujuan'] is Map) ? Map<String, dynamic>.from(item['bidang_tujuan']) : {};
    final Map<String, dynamic> pegawaiInfo = (item['pegawai'] is Map) ? Map<String, dynamic>.from(item['pegawai']) : {};

    final nama = tamuInfo['nama']?.toString() ?? 'Tamu';
    final instansi = tamuInfo['instansi_opd']?.toString() ?? '-';
    final bidang = bidangInfo['nama_bidang']?.toString() ?? 'BKPSDM';
    final pegawai = pegawaiInfo['nama']?.toString() ?? 'Semua Pegawai';
    final keperluan = item['keperluan']?.toString() ?? '-';
    final status = item['status']?.toString() ?? 'pending';
    final tiket = item['nomor_tiket']?.toString() ?? '-';
    final waktu = item['waktu_diajukan']?.toString() ?? '';

    String timeStr = '-';
    bool isMissed = false;
    try {
      final dt = DateTime.parse(waktu);
      final now = DateTime.now();
      timeStr = '${dt.hour.toString().padLeft(2, '0')}:${dt.minute.toString().padLeft(2, '0')} WIB';
      if (dt.isBefore(DateTime(now.year, now.month, now.day)) && ['pending', 'disetujui', 'diproses'].contains(status)) {
        isMissed = true;
      }
    } catch (_) {}

    Color statusBg;
    Color statusText;
    String statusLabel;

    if (isMissed) {
      statusBg = const Color(0xFFFEF2F2);
      statusText = const Color(0xFFDC2626);
      statusLabel = 'Terlewat';
    } else {
      switch (status) {
        case 'pending':
          statusBg = AppTheme.statusYellowBg;
          statusText = AppTheme.statusYellowText;
          statusLabel = 'Pending';
          break;
        case 'disetujui':
          statusBg = AppTheme.statusBlueBg;
          statusText = AppTheme.statusBlueText;
          statusLabel = 'Disetujui';
          break;
        case 'diproses':
          statusBg = AppTheme.statusPurpleBg;
          statusText = AppTheme.statusPurpleText;
          statusLabel = 'Diproses';
          break;
        case 'selesai':
          statusBg = AppTheme.statusGreenBg;
          statusText = AppTheme.statusGreenText;
          statusLabel = 'Selesai';
          break;
        case 'ditolak':
          statusBg = const Color(0xFFFEF2F2);
          statusText = const Color(0xFFDC2626);
          statusLabel = 'Ditolak';
          break;
        default:
          statusBg = const Color(0xFFF1F5F9);
          statusText = AppTheme.textDark;
          statusLabel = status.toUpperCase();
      }
    }

    final initials = nama.length >= 2 ? nama.substring(0, 2).toUpperCase() : 'TM';

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: AppTheme.softShadow,
        border: Border.all(color: isMissed ? const Color(0xFFFCA5A5) : const Color(0xFFF1F5F9), width: 1.5),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Row 1: Avatar + Nama + Status Badge
            Row(
              children: [
                Container(
                  width: 44,
                  height: 44,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    color: isMissed ? const Color(0xFFFEE2E2) : AppTheme.lightBlueBg,
                    border: Border.all(color: isMissed ? const Color(0xFFFCA5A5) : const Color(0xFFBFDBFE)),
                  ),
                  child: Center(
                    child: Text(
                      initials,
                      style: GoogleFonts.outfit(
                        fontWeight: FontWeight.w800,
                        color: isMissed ? const Color(0xFFDC2626) : AppTheme.primaryRoyalBlue,
                        fontSize: 15,
                      ),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        nama,
                        style: GoogleFonts.outfit(
                          fontSize: 15,
                          fontWeight: FontWeight.w800,
                          color: AppTheme.textDark,
                        ),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                      Text(
                        'Instansi: $instansi',
                        style: GoogleFonts.plusJakartaSans(
                          fontSize: 11,
                          fontWeight: FontWeight.w600,
                          color: AppTheme.textMuted,
                        ),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                  decoration: BoxDecoration(
                    color: statusBg,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Text(
                    statusLabel,
                    style: GoogleFonts.plusJakartaSans(
                      fontSize: 10,
                      fontWeight: FontWeight.w800,
                      color: statusText,
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),

            // Row 2: Keperluan Info Box
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: const Color(0xFFF8FAFC),
                borderRadius: BorderRadius.circular(14),
                border: Border.all(color: const Color(0xFFE2E8F0)),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      const Icon(Icons.business_center_rounded, size: 14, color: AppTheme.primaryRoyalBlue),
                      const SizedBox(width: 6),
                      Expanded(
                        child: Text(
                          '$bidang • Dituju: $pegawai',
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 11,
                            fontWeight: FontWeight.w700,
                            color: AppTheme.primaryRoyalBlue,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 6),
                  Text(
                    'Keperluan: $keperluan',
                    style: GoogleFonts.plusJakartaSans(
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                      color: AppTheme.textDark,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 10),

            // Row 3: Tiket & Jam Pertemuan
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  tiket,
                  style: GoogleFonts.firaCode(
                    fontSize: 11,
                    fontWeight: FontWeight.bold,
                    color: AppTheme.primaryRoyalBlue,
                  ),
                ),
                Row(
                  children: [
                    const Icon(Icons.access_time_rounded, size: 13, color: AppTheme.textLight),
                    const SizedBox(width: 4),
                    Text(
                      timeStr,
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

            if (canManageCheckinout && status != 'selesai' && status != 'ditolak') ...[
              const SizedBox(height: 12),
              SizedBox(
                width: double.infinity,
                height: 38,
                child: OutlinedButton.icon(
                  onPressed: () => _showCheckoutSheet(item),
                  style: OutlinedButton.styleFrom(
                    foregroundColor: const Color(0xFFDC2626),
                    side: const BorderSide(color: Color(0xFFFCA5A5)),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    backgroundColor: const Color(0xFFFEF2F2),
                  ),
                  icon: const Icon(Icons.logout_rounded, size: 16),
                  label: Text(
                    'Check-Out Tamu',
                    style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w700),
                  ),
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }
}

class _CheckoutModalSheet extends StatefulWidget {
  final int appointmentId;
  final String namaTamu;
  final VoidCallback onSuccess;

  const _CheckoutModalSheet({
    required this.appointmentId,
    required this.namaTamu,
    required this.onSuccess,
  });

  @override
  State<_CheckoutModalSheet> createState() => _CheckoutModalSheetState();
}

class _CheckoutModalSheetState extends State<_CheckoutModalSheet> {
  String _checkoutStatus = 'selesai'; // 'selesai' or 'pertemuan_lanjutan'
  bool _isSubmitting = false;

  // Pertemuan Lanjutan
  List<Map<String, dynamic>> _masalahs = [];
  int? _selectedMasalahId;
  final _keperluanController = TextEditingController();
  DateTime _waktuPertemuan = DateTime.now().add(const Duration(days: 1));

  @override
  void initState() {
    super.initState();
    _loadMasalah();
  }

  @override
  void dispose() {
    _keperluanController.dispose();
    super.dispose();
  }

  Future<void> _loadMasalah() async {
    try {
      final masalahs = await ApiService.getMasalah();
      if (mounted) setState(() => _masalahs = masalahs);
    } catch (_) {}
  }

  Future<void> _pickDateTime() async {
    final date = await showDatePicker(
      context: context,
      initialDate: _waktuPertemuan,
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
    );
    if (date == null) return;

    if (!mounted) return;
    final time = await showTimePicker(
      context: context,
      initialTime: TimeOfDay.fromDateTime(_waktuPertemuan),
    );
    if (time == null) return;

    setState(() {
      _waktuPertemuan = DateTime(date.year, date.month, date.day, time.hour, time.minute);
    });
  }

  Future<void> _submitCheckout() async {
    if (_checkoutStatus == 'pertemuan_lanjutan') {
      if (_selectedMasalahId == null) {
        GlassNotification.show(context, message: 'Pilih topik masalah pertemuan selanjutnya.', type: GlassType.warning);
        return;
      }
      if (_keperluanController.text.trim().isEmpty) {
        GlassNotification.show(context, message: 'Isi keperluan pertemuan selanjutnya.', type: GlassType.warning);
        return;
      }
    }

    setState(() => _isSubmitting = true);

    try {
      final res = await ApiService.checkoutTamu(
        appointmentId: widget.appointmentId,
        checkoutStatus: _checkoutStatus,
        waktuPertemuanSelanjutnya: _checkoutStatus == 'pertemuan_lanjutan'
            ? DateFormat('yyyy-MM-dd HH:mm:ss').format(_waktuPertemuan)
            : null,
        keperluanSelanjutnya: _checkoutStatus == 'pertemuan_lanjutan' ? _keperluanController.text.trim() : null,
        masalahSelanjutnyaId: _checkoutStatus == 'pertemuan_lanjutan' ? _selectedMasalahId : null,
      );

      if (!mounted) return;

      if (res['success'] == true) {
        GlassNotification.show(context, message: '✅ ${res['message']}', type: GlassType.success);
        Navigator.pop(context);
        widget.onSuccess();
      } else {
        GlassNotification.show(context, message: res['message'] ?? 'Gagal check-out tamu.', type: GlassType.error);
      }
    } catch (e) {
      if (mounted) GlassNotification.show(context, message: 'Gagal memproses: $e', type: GlassType.error);
    } finally {
      if (mounted) setState(() => _isSubmitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsets.only(bottom: MediaQuery.of(context).viewInsets.bottom),
      child: Container(
        padding: const EdgeInsets.all(20),
        decoration: const BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
        ),
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Center(
                child: Container(
                  width: 36,
                  height: 4,
                  decoration: BoxDecoration(color: const Color(0xFFCBD5E1), borderRadius: BorderRadius.circular(2)),
                ),
              ),
              const SizedBox(height: 16),
              Text('Check-Out Tamu: ${widget.namaTamu}',
                  style: GoogleFonts.outfit(fontSize: 18, fontWeight: FontWeight.w800, color: AppTheme.textDark)),
              const SizedBox(height: 4),
              Text('Pilih status penyelesaian kunjungan',
                  style: GoogleFonts.plusJakartaSans(fontSize: 12, color: AppTheme.textMuted)),
              const SizedBox(height: 16),

              // Mode Check-Out Toggle
              Row(
                children: [
                  Expanded(
                    child: InkWell(
                      onTap: () => setState(() => _checkoutStatus = 'selesai'),
                      borderRadius: BorderRadius.circular(12),
                      child: Container(
                        padding: const EdgeInsets.symmetric(vertical: 12),
                        decoration: BoxDecoration(
                          color: _checkoutStatus == 'selesai' ? const Color(0xFFDC2626) : const Color(0xFFF8FAFC),
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: _checkoutStatus == 'selesai' ? const Color(0xFFDC2626) : const Color(0xFFE2E8F0)),
                        ),
                        child: Center(
                          child: Text(
                            'Selesai Kunjungan',
                            style: GoogleFonts.plusJakartaSans(
                              fontSize: 12,
                              fontWeight: FontWeight.w700,
                              color: _checkoutStatus == 'selesai' ? Colors.white : AppTheme.textDark,
                            ),
                          ),
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: InkWell(
                      onTap: () => setState(() => _checkoutStatus = 'pertemuan_lanjutan'),
                      borderRadius: BorderRadius.circular(12),
                      child: Container(
                        padding: const EdgeInsets.symmetric(vertical: 12),
                        decoration: BoxDecoration(
                          color: _checkoutStatus == 'pertemuan_lanjutan' ? AppTheme.primaryRoyalBlue : const Color(0xFFF8FAFC),
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: _checkoutStatus == 'pertemuan_lanjutan' ? AppTheme.primaryRoyalBlue : const Color(0xFFE2E8F0)),
                        ),
                        child: Center(
                          child: Text(
                            'Pertemuan Lanjutan',
                            style: GoogleFonts.plusJakartaSans(
                              fontSize: 12,
                              fontWeight: FontWeight.w700,
                              color: _checkoutStatus == 'pertemuan_lanjutan' ? Colors.white : AppTheme.textDark,
                            ),
                          ),
                        ),
                      ),
                    ),
                  ),
                ],
              ),

              if (_checkoutStatus == 'pertemuan_lanjutan') ...[
                const SizedBox(height: 16),
                Text('Topik Layanan / Masalah Lanjutan *', style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w700)),
                const SizedBox(height: 6),
                DropdownButtonFormField<int>(
                  value: _selectedMasalahId,
                  isExpanded: true,
                  decoration: InputDecoration(
                    hintText: '-- Pilih Topik Masalah Lanjutan --',
                    contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                  items: _masalahs.map((m) {
                    final bidangName = m['bidang'] != null ? ' (${m['bidang']['nama_bidang']})' : '';
                    return DropdownMenuItem<int>(
                      value: m['id'],
                      child: Text('${m['nama_kategori'] ?? '-'}$bidangName', overflow: TextOverflow.ellipsis, maxLines: 1),
                    );
                  }).toList(),
                  onChanged: (val) => setState(() => _selectedMasalahId = val),
                ),
                const SizedBox(height: 4),
                Text(
                  '💡 Bidang & Staf penanggung jawab akan ditentukan secara otomatis.',
                  style: GoogleFonts.plusJakartaSans(fontSize: 10, color: AppTheme.textMuted),
                ),
                const SizedBox(height: 12),
                Text('Keperluan Lanjutan *', style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w700)),
                const SizedBox(height: 6),
                TextField(
                  controller: _keperluanController,
                  decoration: InputDecoration(
                    hintText: 'Tuliskan keperluan pertemuan selanjutnya...',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                ),
                const SizedBox(height: 12),
                Text('Waktu Pertemuan Selanjutnya *', style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w700)),
                const SizedBox(height: 6),
                InkWell(
                  onTap: _pickDateTime,
                  child: Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
                    decoration: BoxDecoration(
                      border: Border.all(color: const Color(0xFFCBD5E1)),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Row(
                      children: [
                        const Icon(Icons.calendar_month_rounded, size: 18, color: AppTheme.primaryRoyalBlue),
                        const SizedBox(width: 8),
                        Text(DateFormat('dd/MM/yyyy, HH:mm').format(_waktuPertemuan), style: GoogleFonts.plusJakartaSans(fontWeight: FontWeight.w700)),
                      ],
                    ),
                  ),
                ),
              ],

              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                height: 48,
                child: ElevatedButton.icon(
                  onPressed: _isSubmitting ? null : _submitCheckout,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _checkoutStatus == 'selesai' ? const Color(0xFFDC2626) : AppTheme.primaryRoyalBlue,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                  ),
                  icon: _isSubmitting
                      ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                      : const Icon(Icons.check_circle_rounded),
                  label: Text(
                    _isSubmitting ? 'Memproses...' : 'Proses Check-Out',
                    style: GoogleFonts.plusJakartaSans(fontSize: 14, fontWeight: FontWeight.w800),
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
