import 'dart:io';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import 'package:path_provider/path_provider.dart';
import '../theme/app_theme.dart';
import '../services/api_service.dart';
import '../services/notification_service.dart';
import '../widgets/glass_notification.dart';

class RekapScreen extends StatefulWidget {
  const RekapScreen({super.key});

  @override
  State<RekapScreen> createState() => _RekapScreenState();
}

class _RekapScreenState extends State<RekapScreen> {
  String _jenisLaporan = 'semua';
  late DateTime _periodeMulai;
  late DateTime _periodeSelesai;
  bool _isLoading = false;
  bool _hasFetched = false;
  List<Map<String, dynamic>> _data = [];
  int _totalRecords = 0;

  @override
  void initState() {
    super.initState();
    final now = DateTime.now();
    _periodeMulai = DateTime(now.year, now.month, 1);
    _periodeSelesai = now;
  }

  Future<void> _fetchData() async {
    setState(() {
      _isLoading = true;
      _hasFetched = true;
    });

    try {
      final res = await ApiService.getLaporan(
        jenisLaporan: _jenisLaporan,
        periodeMulai: DateFormat('yyyy-MM-dd').format(_periodeMulai),
        periodeSelesai: DateFormat('yyyy-MM-dd').format(_periodeSelesai),
      );

      if (res['success'] == true) {
        setState(() {
          _data = List<Map<String, dynamic>>.from(res['data'] ?? []);
          _totalRecords = res['meta']?['total'] ?? _data.length;
        });
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(res['message'] ?? 'Gagal memuat data rekap.', style: GoogleFonts.plusJakartaSans()),
              backgroundColor: const Color(0xFFDC2626),
            ),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Gagal terhubung ke server.', style: GoogleFonts.plusJakartaSans()),
            backgroundColor: const Color(0xFFDC2626),
          ),
        );
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  Future<void> _pickDate(bool isStart) async {
    final initial = isStart ? _periodeMulai : _periodeSelesai;
    final picked = await showDatePicker(
      context: context,
      initialDate: initial,
      firstDate: DateTime(2024),
      lastDate: DateTime.now().add(const Duration(days: 1)),
      builder: (ctx, child) {
        return Theme(
          data: Theme.of(ctx).copyWith(
            colorScheme: const ColorScheme.light(
              primary: AppTheme.primaryRoyalBlue,
              onPrimary: Colors.white,
              surface: Colors.white,
              onSurface: AppTheme.textDark,
            ),
          ),
          child: child!,
        );
      },
    );
    if (picked != null) {
      setState(() {
        if (isStart) {
          _periodeMulai = picked;
          if (_periodeMulai.isAfter(_periodeSelesai)) {
            _periodeSelesai = _periodeMulai;
          }
        } else {
          _periodeSelesai = picked;
          if (_periodeSelesai.isBefore(_periodeMulai)) {
            _periodeMulai = _periodeSelesai;
          }
        }
      });
    }
  }

  Future<Directory> _getPublicDownloadDirectory() async {
    if (Platform.isAndroid) {
      final downloadDir = Directory('/storage/emulated/0/Download');
      if (await downloadDir.exists()) {
        return downloadDir;
      }
      final extDir = await getExternalStorageDirectory();
      if (extDir != null) return extDir;
    }
    return await getApplicationDocumentsDirectory();
  }

  Future<void> _exportPdf() async {
    try {
      final pdfContent = await ApiService.getExportPdfContent(
        jenisLaporan: _jenisLaporan,
        periodeMulai: DateFormat('yyyy-MM-dd').format(_periodeMulai),
        periodeSelesai: DateFormat('yyyy-MM-dd').format(_periodeSelesai),
      );

      final dir = await _getPublicDownloadDirectory();
      final filename = 'Laporan_${_jenisLaporan}_${DateFormat('yyyyMMdd').format(_periodeMulai)}_s_d_${DateFormat('yyyyMMdd').format(_periodeSelesai)}.html';
      final file = File('${dir.path}/$filename');
      await file.writeAsString(pdfContent);

      // Trigger status bar notification on Android
      await NotificationService.showNotification(
        title: 'Unduh Dokumen PDF Berhasil',
        body: '📄 File $filename telah tersimpan di folder Download HP Anda.',
      );

      if (!mounted) return;

      GlassNotification.show(
        context,
        message: '📄 Dokumen PDF tersimpan di folder Download HP!',
        type: GlassType.success,
      );

      // Show Glassmorphism Printable Report Sheet directly inside app
      _showReportPreviewSheet(title: 'Dokumen Laporan Cetak (PDF)', file: file, content: pdfContent, isHtml: true);
    } catch (e) {
      if (mounted) {
        GlassNotification.show(
          context,
          message: 'Gagal mengunduh dokumen PDF.',
          type: GlassType.error,
        );
      }
    }
  }

  Future<void> _exportExcel() async {
    try {
      final csvData = await ApiService.getExportExcelContent(
        jenisLaporan: _jenisLaporan,
        periodeMulai: DateFormat('yyyy-MM-dd').format(_periodeMulai),
        periodeSelesai: DateFormat('yyyy-MM-dd').format(_periodeSelesai),
      );

      final dir = await _getPublicDownloadDirectory();
      final filename = 'Laporan_${_jenisLaporan}_${DateFormat('yyyyMMdd').format(_periodeMulai)}_s_d_${DateFormat('yyyyMMdd').format(_periodeSelesai)}.csv';
      final file = File('${dir.path}/$filename');
      await file.writeAsString(csvData);

      // Trigger status bar notification on Android
      await NotificationService.showNotification(
        title: 'Unduh File Excel Berhasil',
        body: '📊 File $filename telah tersimpan di folder Download HP Anda.',
      );

      if (!mounted) return;

      GlassNotification.show(
        context,
        message: '📊 File Excel (.csv) tersimpan di folder Download HP!',
        type: GlassType.success,
      );

      _showReportPreviewSheet(title: 'File Excel Laporan (.csv)', file: file, content: csvData, isHtml: false);
    } catch (e) {
      if (mounted) {
        GlassNotification.show(
          context,
          message: 'Gagal mengekspor file Excel.',
          type: GlassType.error,
        );
      }
    }
  }

  void _showReportPreviewSheet({
    required String title,
    required File file,
    required String content,
    required bool isHtml,
  }) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => Container(
        height: MediaQuery.of(context).size.height * 0.78,
        decoration: BoxDecoration(
          color: Colors.white.withOpacity(0.96),
          borderRadius: const BorderRadius.vertical(top: Radius.circular(28)),
          border: Border.all(color: Colors.white.withOpacity(0.5)),
          boxShadow: [
            BoxShadow(color: Colors.black.withOpacity(0.12), blurRadius: 30, offset: const Offset(0, -10)),
          ],
        ),
        child: Column(
          children: [
            const SizedBox(height: 12),
            Container(width: 40, height: 4, decoration: BoxDecoration(color: Colors.grey[300], borderRadius: BorderRadius.circular(2))),
            const SizedBox(height: 16),
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 20),
              child: Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(color: isHtml ? const Color(0xFFEFF6FF) : const Color(0xFFECFDF5), borderRadius: BorderRadius.circular(10)),
                    child: Icon(isHtml ? Icons.picture_as_pdf_rounded : Icons.table_chart_rounded, color: isHtml ? AppTheme.primaryRoyalBlue : const Color(0xFF059669), size: 20),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(title, style: GoogleFonts.outfit(fontSize: 16, fontWeight: FontWeight.w800)),
                        Text('Tersimpan di: ${file.path}', style: GoogleFonts.plusJakartaSans(fontSize: 10, color: AppTheme.textMuted), maxLines: 1, overflow: TextOverflow.ellipsis),
                      ],
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 12),
            const Divider(height: 1),
            Expanded(
              child: SingleChildScrollView(
                padding: const EdgeInsets.all(16),
                child: Container(
                  width: double.infinity,
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(color: const Color(0xFFF8FAFC), borderRadius: BorderRadius.circular(12), border: Border.all(color: const Color(0xFFE2E8F0))),
                  child: SelectableText(
                    content,
                    style: GoogleFonts.jetBrainsMono(fontSize: 11, color: AppTheme.textDark),
                  ),
                ),
              ),
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 8, 16, 24),
              child: Row(
                children: [
                  Expanded(
                    child: OutlinedButton.icon(
                      style: OutlinedButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                        side: BorderSide(color: isHtml ? AppTheme.primaryRoyalBlue : const Color(0xFF059669)),
                      ),
                      onPressed: () {
                        Clipboard.setData(ClipboardData(text: content));
                        GlassNotification.show(
                          context,
                          message: '📋 Data laporan berhasil disalin ke papan klip!',
                          type: GlassType.info,
                        );
                      },
                      icon: Icon(Icons.copy_rounded, color: isHtml ? AppTheme.primaryRoyalBlue : const Color(0xFF059669)),
                      label: Text('Salin Data', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w800, color: isHtml ? AppTheme.primaryRoyalBlue : const Color(0xFF059669))),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: ElevatedButton.icon(
                      style: ElevatedButton.styleFrom(
                        backgroundColor: isHtml ? AppTheme.primaryRoyalBlue : const Color(0xFF059669),
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                      ),
                      onPressed: () => Navigator.pop(ctx),
                      icon: const Icon(Icons.check_circle_outline_rounded),
                      label: Text('Selesai', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w800)),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        backgroundColor: AppTheme.primaryRoyalBlue,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_rounded, color: Colors.white),
          onPressed: () => Navigator.pop(context),
        ),
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Rekap & Pelaporan',
              style: GoogleFonts.outfit(fontWeight: FontWeight.w800, fontSize: 19, color: Colors.white),
            ),
            Text(
              'Data Kunjungan & Pengaduan',
              style: GoogleFonts.plusJakartaSans(fontSize: 11, color: const Color(0xFFBFDBFE), fontWeight: FontWeight.w500),
            ),
          ],
        ),
      ),
      body: Column(
        children: [
          // Filter Section
          Container(
            margin: const EdgeInsets.fromLTRB(16, 16, 16, 0),
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(20),
              boxShadow: AppTheme.softShadow,
              border: Border.all(color: const Color(0xFFE2E8F0)),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: AppTheme.lightBlueBg,
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: const Icon(Icons.filter_list_rounded, color: AppTheme.primaryRoyalBlue, size: 18),
                    ),
                    const SizedBox(width: 10),
                    Text(
                      'Filter Laporan',
                      style: GoogleFonts.outfit(fontSize: 15, fontWeight: FontWeight.w800, color: AppTheme.textDark),
                    ),
                  ],
                ),
                const SizedBox(height: 14),

                // Jenis Laporan Dropdown
                Text(
                  'JENIS LAPORAN',
                  style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w800, color: AppTheme.textMuted, letterSpacing: 1),
                ),
                const SizedBox(height: 6),
                Container(
                  decoration: BoxDecoration(
                    color: const Color(0xFFF8FAFC),
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: const Color(0xFFE2E8F0)),
                  ),
                  padding: const EdgeInsets.symmetric(horizontal: 14),
                  child: DropdownButtonHideUnderline(
                    child: DropdownButton<String>(
                      value: _jenisLaporan,
                      isExpanded: true,
                      icon: const Icon(Icons.keyboard_arrow_down_rounded, color: AppTheme.primaryRoyalBlue),
                      style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark),
                      items: const [
                        DropdownMenuItem(value: 'semua', child: Text('Semua Jenis Layanan')),
                        DropdownMenuItem(value: 'tamu', child: Text('Buku Tamu & Kunjungan')),
                        DropdownMenuItem(value: 'konsultasi', child: Text('Layanan Online ASN')),
                        DropdownMenuItem(value: 'pengaduan', child: Text('Pengaduan Masyarakat')),
                      ],
                      onChanged: (val) {
                        if (val != null) setState(() => _jenisLaporan = val);
                      },
                    ),
                  ),
                ),
                const SizedBox(height: 14),

                // Date Range Row
                Row(
                  children: [
                    Expanded(
                      child: _buildDateField('MULAI', _periodeMulai, () => _pickDate(true)),
                    ),
                    const SizedBox(width: 10),
                    Expanded(
                      child: _buildDateField('SELESAI', _periodeSelesai, () => _pickDate(false)),
                    ),
                  ],
                ),
                const SizedBox(height: 14),

                // Tampilkan Button
                SizedBox(
                  width: double.infinity,
                  height: 46,
                  child: ElevatedButton.icon(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppTheme.primaryRoyalBlue,
                      foregroundColor: Colors.white,
                      elevation: 4,
                      shadowColor: AppTheme.primaryRoyalBlue.withOpacity(0.4),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                    ),
                    onPressed: _isLoading ? null : _fetchData,
                    icon: _isLoading
                        ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                        : const Icon(Icons.search_rounded, size: 20),
                    label: Text(
                      _isLoading ? 'Memuat...' : 'Tampilkan Data',
                      style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w800),
                    ),
                  ),
                ),
              ],
            ),
          ),

          // Summary Badge
          if (_hasFetched && !_isLoading)
            Container(
              margin: const EdgeInsets.fromLTRB(16, 12, 16, 0),
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
              decoration: BoxDecoration(
                color: _totalRecords > 0 ? const Color(0xFFEFF6FF) : const Color(0xFFFEF2F2),
                borderRadius: BorderRadius.circular(12),
                border: Border.all(
                  color: _totalRecords > 0 ? const Color(0xFFBFDBFE) : const Color(0xFFFCA5A5),
                ),
              ),
              child: Row(
                children: [
                  Icon(
                    _totalRecords > 0 ? Icons.analytics_rounded : Icons.inbox_rounded,
                    size: 18,
                    color: _totalRecords > 0 ? AppTheme.primaryRoyalBlue : const Color(0xFFDC2626),
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: RichText(
                      text: TextSpan(
                        style: GoogleFonts.plusJakartaSans(fontSize: 12, color: AppTheme.textMedium),
                        children: [
                          TextSpan(
                            text: '$_totalRecords data ',
                            style: const TextStyle(fontWeight: FontWeight.w900, color: AppTheme.primaryRoyalBlue),
                          ),
                          TextSpan(text: _jenisLaporan == 'tamu' ? 'kunjungan' : (_jenisLaporan == 'pengaduan' ? 'pengaduan' : 'konsultasi online')),
                          const TextSpan(text: '  •  '),
                          TextSpan(
                            text: '${DateFormat('dd/MM/yyyy').format(_periodeMulai)} - ${DateFormat('dd/MM/yyyy').format(_periodeSelesai)}',
                            style: const TextStyle(fontWeight: FontWeight.w700),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),

          // Export Buttons Row
          if (_hasFetched && !_isLoading && _totalRecords > 0)
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 10, 16, 4),
              child: Row(
                children: [
                  // Excel Export Button
                  Expanded(
                    child: OutlinedButton.icon(
                      style: OutlinedButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 11),
                        side: const BorderSide(color: Color(0xFF10B981), width: 1.5),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        backgroundColor: const Color(0xFFECFDF5),
                      ),
                      onPressed: _exportExcel,
                      icon: const Icon(Icons.table_chart_rounded, size: 18, color: Color(0xFF059669)),
                      label: Text(
                        'Ekspor Excel',
                        style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w800, color: const Color(0xFF059669)),
                      ),
                    ),
                  ),
                  const SizedBox(width: 10),
                  // PDF Export Button
                  Expanded(
                    child: ElevatedButton.icon(
                      style: ElevatedButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 11),
                        backgroundColor: AppTheme.primaryRoyalBlue,
                        foregroundColor: Colors.white,
                        elevation: 2,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                      ),
                      onPressed: _exportPdf,
                      icon: const Icon(Icons.picture_as_pdf_rounded, size: 18),
                      label: Text(
                        'Cetak PDF',
                        style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w800),
                      ),
                    ),
                  ),
                ],
              ),
            ),

          const SizedBox(height: 8),

          // Data List
          Expanded(
            child: _isLoading
                ? const Center(child: CircularProgressIndicator(color: AppTheme.primaryRoyalBlue))
                : !_hasFetched
                    ? _buildInitialState()
                    : _data.isEmpty
                        ? _buildEmptyState()
                        : ListView.builder(
                            padding: const EdgeInsets.fromLTRB(16, 4, 16, 95),
                            itemCount: _data.length,
                            itemBuilder: (ctx, index) {
                              final item = _data[index];
                              if (_jenisLaporan == 'semua') {
                                final kanal = item['kanal'] ?? '';
                                if (kanal == 'Layanan Online ASN' || item.containsKey('kode_tiket') || item.containsKey('metode_penanganan')) {
                                  return _buildKonsultasiCard(item, index);
                                } else if (kanal == 'Pengaduan Masyarakat') {
                                  return _buildPengaduanCard(item, index);
                                } else {
                                  return _buildTamuCard(item, index);
                                }
                              } else if (_jenisLaporan == 'tamu') {
                                return _buildTamuCard(item, index);
                              } else if (_jenisLaporan == 'pengaduan') {
                                return _buildPengaduanCard(item, index);
                              } else {
                                return _buildKonsultasiCard(item, index);
                              }
                            },
                          ),
          ),
        ],
      ),
    );
  }

  Widget _buildDateField(String label, DateTime date, VoidCallback onTap) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w800, color: AppTheme.textMuted, letterSpacing: 1),
        ),
        const SizedBox(height: 6),
        GestureDetector(
          onTap: onTap,
          child: Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
            decoration: BoxDecoration(
              color: const Color(0xFFF8FAFC),
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: const Color(0xFFE2E8F0)),
            ),
            child: Row(
              children: [
                const Icon(Icons.calendar_today_rounded, size: 15, color: AppTheme.primaryRoyalBlue),
                const SizedBox(width: 8),
                Text(
                  DateFormat('dd/MM/yyyy').format(date),
                  style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w700, color: AppTheme.textDark),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildInitialState() {
    return Center(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            padding: const EdgeInsets.all(24),
            decoration: const BoxDecoration(
              color: AppTheme.lightBlueBg,
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.assignment_outlined, size: 48, color: AppTheme.primaryRoyalBlue),
          ),
          const SizedBox(height: 16),
          Text(
            'Atur Filter Terlebih Dahulu',
            style: GoogleFonts.outfit(fontSize: 16, fontWeight: FontWeight.w800, color: AppTheme.textDark),
          ),
          const SizedBox(height: 6),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 48),
            child: Text(
              'Pilih jenis laporan dan rentang tanggal, lalu tekan "Tampilkan Data" untuk melihat rekap.',
              textAlign: TextAlign.center,
              style: GoogleFonts.plusJakartaSans(fontSize: 12, color: AppTheme.textMuted, height: 1.5),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            padding: const EdgeInsets.all(24),
            decoration: const BoxDecoration(
              color: Color(0xFFFEF2F2),
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.inbox_rounded, size: 48, color: Color(0xFFDC2626)),
          ),
          const SizedBox(height: 16),
          Text(
            'Tidak Ada Data',
            style: GoogleFonts.outfit(fontSize: 16, fontWeight: FontWeight.w800, color: AppTheme.textDark),
          ),
          const SizedBox(height: 6),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 48),
            child: Text(
              'Tidak ditemukan data untuk rentang tanggal dan jenis laporan yang dipilih.',
              textAlign: TextAlign.center,
              style: GoogleFonts.plusJakartaSans(fontSize: 12, color: AppTheme.textMuted, height: 1.5),
            ),
          ),
        ],
      ),
    );
  }

  // ─── TAMU CARD ───
  Widget _buildTamuCard(Map<String, dynamic> item, int index) {
    final bool isAduan = item['tipe'] == 'Aduan';
    final String tiket = item['nomor_tiket'] ?? '-';
    final String nama = item['nama_tamu'] ?? '-';
    final String topik = item['topik_masalah'] ?? '-';
    final String kategoriAduan = item['kategori_aduan'] ?? '-';
    final String bidang = item['bidang_tujuan'] ?? '-';
    final String pegawai = item['pegawai_tujuan'] ?? '-';
    final String keperluan = item['keperluan'] ?? '-';
    final String nikNip = item['nik_nip'] ?? '-';
    final String noHp = item['no_hp'] ?? '-';
    final String instansi = item['instansi'] ?? '-';
    final String checkin = _formatDateTime(item['waktu_checkin']);
    final String? checkout = item['waktu_checkout'] != null ? _formatDateTime(item['waktu_checkout']) : null;

    return Container(
      margin: const EdgeInsets.only(bottom: 10),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF0F172A).withOpacity(0.04),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
        border: Border.all(color: const Color(0xFFF1F5F9)),
      ),
      child: Padding(
        padding: const EdgeInsets.all(14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header: Index + Tipe Badge + Tiket
            Row(
              children: [
                Container(
                  width: 28,
                  height: 28,
                  decoration: BoxDecoration(
                    color: const Color(0xFFF1F5F9),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Center(
                    child: Text(
                      '${index + 1}',
                      style: GoogleFonts.outfit(fontSize: 12, fontWeight: FontWeight.w900, color: AppTheme.textMuted),
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                  decoration: BoxDecoration(
                    color: isAduan ? const Color(0xFFFEF2F2) : const Color(0xFFEFF6FF),
                    borderRadius: BorderRadius.circular(6),
                    border: Border.all(
                      color: isAduan ? const Color(0xFFFCA5A5) : const Color(0xFFBFDBFE),
                      width: 0.8,
                    ),
                  ),
                  child: Text(
                    isAduan ? 'Aduan' : 'Konsultasi',
                    style: GoogleFonts.plusJakartaSans(
                      fontSize: 10,
                      fontWeight: FontWeight.w800,
                      color: isAduan ? const Color(0xFFDC2626) : AppTheme.primaryRoyalBlue,
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    tiket,
                    style: GoogleFonts.jetBrainsMono(fontSize: 11, fontWeight: FontWeight.w700, color: AppTheme.primaryRoyalBlue),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 10),

            // Nama Tamu
            Text(
              nama,
              style: GoogleFonts.outfit(fontSize: 15, fontWeight: FontWeight.w800, color: AppTheme.textDark),
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
            ),
            Row(
              children: [
                if (nikNip != '-') ...[
                  Text('NIP/NIK: $nikNip', style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.textMuted)),
                  if (noHp != '-' || instansi != '-') Text('  •  ', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                ],
                if (noHp != '-') ...[
                  Text('HP: $noHp', style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.textMuted)),
                  if (instansi != '-') Text('  •  ', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                ],
                if (instansi != '-')
                  Expanded(
                    child: Text(instansi, style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.textMuted), overflow: TextOverflow.ellipsis),
                  ),
              ],
            ),
            const SizedBox(height: 8),

            // Topik Masalah & Kategori Aduan Badges
            if (topik != '-' || kategoriAduan != '-') ...[
              Wrap(
                spacing: 6,
                runSpacing: 4,
                children: [
                  if (topik != '-')
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                      decoration: BoxDecoration(
                        color: const Color(0xFFF3E8FF),
                        borderRadius: BorderRadius.circular(6),
                        border: Border.all(color: const Color(0xFFE9D5FF), width: 0.8),
                      ),
                      child: Text(
                        topik,
                        style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w800, color: const Color(0xFF7E22CE)),
                      ),
                    ),
                  if (kategoriAduan != '-')
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                      decoration: BoxDecoration(
                        color: const Color(0xFFFEF2F2),
                        borderRadius: BorderRadius.circular(6),
                        border: Border.all(color: const Color(0xFFFCA5A5), width: 0.8),
                      ),
                      child: Text(
                        'Aduan: $kategoriAduan',
                        style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w800, color: const Color(0xFFDC2626)),
                      ),
                    ),
                ],
              ),
              const SizedBox(height: 6),
            ],

            // Bidang & Pegawai
            Row(
              children: [
                const Icon(Icons.business_rounded, size: 13, color: AppTheme.primaryRoyalBlue),
                const SizedBox(width: 4),
                Expanded(
                  child: Text(
                    '$bidang  •  $pegawai',
                    style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w700, color: AppTheme.primaryRoyalBlue),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 4),

            // Keperluan
            Row(
              children: [
                const Icon(Icons.description_outlined, size: 13, color: AppTheme.textMuted),
                const SizedBox(width: 4),
                Expanded(
                  child: Text(
                    keperluan,
                    style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMedium),
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),

            const SizedBox(height: 8),
            const Divider(height: 1, color: Color(0xFFF1F5F9)),
            const SizedBox(height: 8),

            // Waktu
            Row(
              children: [
                const Icon(Icons.login_rounded, size: 13, color: Color(0xFF059669)),
                const SizedBox(width: 4),
                Text(
                  'Masuk: $checkin',
                  style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w700, color: AppTheme.textMedium),
                ),
                const Spacer(),
                if (checkout != null) ...[
                  const Icon(Icons.logout_rounded, size: 13, color: Color(0xFFDC2626)),
                  const SizedBox(width: 4),
                  Text(
                    'Keluar: $checkout',
                    style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w700, color: AppTheme.textMedium),
                  ),
                ] else
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                    decoration: BoxDecoration(
                      color: const Color(0xFFD1FAE5),
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(
                      'AKTIF',
                      style: GoogleFonts.plusJakartaSans(fontSize: 9, fontWeight: FontWeight.w900, color: const Color(0xFF059669)),
                    ),
                  ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  // ─── PENGADUAN CARD ───
  Widget _buildPengaduanCard(Map<String, dynamic> item, int index) {
    final String tiket = item['nomor_tiket'] ?? '-';
    final String nama = item['nama_pelapor'] ?? '-';
    final String kategori = item['kategori'] ?? '-';
    final String bidang = item['bidang'] ?? 'Belum Didisposisi';
    final String isi = item['isi_aduan'] ?? '-';
    final String status = item['status'] ?? '-';
    final String tanggal = _formatDateTime(item['tanggal']);

    final statusColors = _getStatusColor(status);

    return Container(
      margin: const EdgeInsets.only(bottom: 10),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF0F172A).withOpacity(0.04),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
        border: Border.all(color: const Color(0xFFF1F5F9)),
      ),
      child: Padding(
        padding: const EdgeInsets.all(14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header: Index + Tiket + Status
            Row(
              children: [
                Container(
                  width: 28,
                  height: 28,
                  decoration: BoxDecoration(
                    color: const Color(0xFFF1F5F9),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Center(
                    child: Text(
                      '${index + 1}',
                      style: GoogleFonts.outfit(fontSize: 12, fontWeight: FontWeight.w900, color: AppTheme.textMuted),
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    tiket,
                    style: GoogleFonts.jetBrainsMono(fontSize: 11, fontWeight: FontWeight.w700, color: AppTheme.primaryRoyalBlue),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                  decoration: BoxDecoration(
                    color: statusColors['bg'],
                    borderRadius: BorderRadius.circular(6),
                    border: Border.all(color: statusColors['border']!, width: 0.8),
                  ),
                  child: Text(
                    status.toUpperCase(),
                    style: GoogleFonts.plusJakartaSans(fontSize: 9, fontWeight: FontWeight.w900, color: statusColors['text']),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 10),

            // Nama Pelapor
            Text(
              nama,
              style: GoogleFonts.outfit(fontSize: 15, fontWeight: FontWeight.w800, color: AppTheme.textDark),
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
            ),
            const SizedBox(height: 6),

            // Kategori & Bidang
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                  decoration: BoxDecoration(
                    color: const Color(0xFFF1F5F9),
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: Text(
                    kategori,
                    style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w700, color: AppTheme.textMedium),
                  ),
                ),
                const SizedBox(width: 6),
                Expanded(
                  child: Text(
                    bidang,
                    style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w700, color: AppTheme.primaryRoyalBlue),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 6),

            // Isi Aduan
            Text(
              isi,
              style: GoogleFonts.plusJakartaSans(fontSize: 12, color: AppTheme.textMedium, height: 1.4),
              maxLines: 3,
              overflow: TextOverflow.ellipsis,
            ),

            const SizedBox(height: 8),
            const Divider(height: 1, color: Color(0xFFF1F5F9)),
            const SizedBox(height: 8),

            // Tanggal
            Row(
              children: [
                const Icon(Icons.schedule_rounded, size: 13, color: AppTheme.textMuted),
                const SizedBox(width: 4),
                Text(
                  tanggal,
                  style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w700, color: AppTheme.textMuted),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Map<String, Color> _getStatusColor(String status) {
    switch (status.toLowerCase()) {
      case 'pending':
        return {
          'bg': const Color(0xFFFEF3C7),
          'text': const Color(0xFFD97706),
          'border': const Color(0xFFFCD34D),
        };
      case 'diproses':
        return {
          'bg': const Color(0xFFEFF6FF),
          'text': AppTheme.primaryRoyalBlue,
          'border': const Color(0xFFBFDBFE),
        };
      case 'selesai':
        return {
          'bg': const Color(0xFFD1FAE5),
          'text': const Color(0xFF059669),
          'border': const Color(0xFF6EE7B7),
        };
      case 'ditolak':
        return {
          'bg': const Color(0xFFFEF2F2),
          'text': const Color(0xFFDC2626),
          'border': const Color(0xFFFCA5A5),
        };
      default:
        return {
          'bg': const Color(0xFFF1F5F9),
          'text': AppTheme.textMedium,
          'border': const Color(0xFFE2E8F0),
        };
    }
  }

  // ─── KONSULTASI ONLINE CARD ───
  Widget _buildKonsultasiCard(Map<String, dynamic> item, int index) {
    final String tiket = item['kode_tiket'] ?? '-';
    final String nama = item['nama_pemohon'] ?? '-';
    final String nip = item['nip_pemohon'] ?? '-';
    final String instansi = item['instansi_pemohon'] ?? '-';
    final String kategori = item['kategori'] ?? '-';
    final String bidang = item['bidang'] ?? 'Umum';
    final String staff = item['staff'] ?? 'Belum Ditentukan';
    final String judul = item['judul'] ?? '-';
    final String metode = (item['metode_penanganan'] ?? 'chat_only').toString().replaceAll('_', ' ').toUpperCase();
    final String status = item['status'] ?? '-';
    final String tanggal = _formatDateTime(item['tanggal']);

    final statusColors = _getKonsultasiStatusColor(status);

    return Container(
      margin: const EdgeInsets.only(bottom: 10),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF0F172A).withOpacity(0.04),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
        border: Border.all(color: const Color(0xFFF1F5F9)),
      ),
      child: Padding(
        padding: const EdgeInsets.all(14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header: Index + Tiket + Status
            Row(
              children: [
                Container(
                  width: 28,
                  height: 28,
                  decoration: BoxDecoration(
                    color: const Color(0xFFF1F5F9),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Center(
                    child: Text(
                      '${index + 1}',
                      style: GoogleFonts.outfit(fontSize: 12, fontWeight: FontWeight.w900, color: AppTheme.textMuted),
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    tiket,
                    style: GoogleFonts.jetBrainsMono(fontSize: 11, fontWeight: FontWeight.w700, color: AppTheme.primaryRoyalBlue),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                  decoration: BoxDecoration(
                    color: statusColors['bg'],
                    borderRadius: BorderRadius.circular(6),
                    border: Border.all(color: statusColors['border']!, width: 0.8),
                  ),
                  child: Text(
                    status.replaceAll('_', ' ').toUpperCase(),
                    style: GoogleFonts.plusJakartaSans(fontSize: 9, fontWeight: FontWeight.w900, color: statusColors['text']),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 10),

            // Nama ASN / Pemohon
            Text(
              nama,
              style: GoogleFonts.outfit(fontSize: 15, fontWeight: FontWeight.w800, color: AppTheme.textDark),
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
            ),
            Text(
              'NIP: $nip  •  $instansi',
              style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.textMuted),
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
            ),
            const SizedBox(height: 8),

            // Kategori & Bidang & Staff
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                  decoration: BoxDecoration(
                    color: const Color(0xFFEFF6FF),
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: Text(
                    kategori,
                    style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w700, color: AppTheme.primaryRoyalBlue),
                  ),
                ),
                const SizedBox(width: 6),
                Expanded(
                  child: Text(
                    '$bidang  (Staff: $staff)',
                    style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w700, color: AppTheme.textMedium),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 6),

            // Judul & Metode
            Row(
              children: [
                const Icon(Icons.chat_bubble_outline_rounded, size: 13, color: AppTheme.primaryRoyalBlue),
                const SizedBox(width: 4),
                Expanded(
                  child: Text(
                    '$judul  [$metode]',
                    style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w600, color: AppTheme.textDark),
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),

            const SizedBox(height: 8),
            const Divider(height: 1, color: Color(0xFFF1F5F9)),
            const SizedBox(height: 8),

            // Tanggal
            Row(
              children: [
                const Icon(Icons.schedule_rounded, size: 13, color: AppTheme.textMuted),
                const SizedBox(width: 4),
                Text(
                  tanggal,
                  style: GoogleFonts.plusJakartaSans(fontSize: 10, fontWeight: FontWeight.w700, color: AppTheme.textMuted),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Map<String, Color> _getKonsultasiStatusColor(String status) {
    switch (status.toLowerCase()) {
      case 'submitted':
        return {
          'bg': const Color(0xFFFEF3C7),
          'text': const Color(0xFFD97706),
          'border': const Color(0xFFFCD34D),
        };
      case 'in_chat':
        return {
          'bg': const Color(0xFFEFF6FF),
          'text': AppTheme.primaryRoyalBlue,
          'border': const Color(0xFFBFDBFE),
        };
      case 'scheduled_gmeet':
      case 'scheduled_office':
        return {
          'bg': const Color(0xFFF3E8FF),
          'text': const Color(0xFF7E22CE),
          'border': const Color(0xFFD8B4FE),
        };
      case 'closed':
        return {
          'bg': const Color(0xFFD1FAE5),
          'text': const Color(0xFF059669),
          'border': const Color(0xFF6EE7B7),
        };
      default:
        return {
          'bg': const Color(0xFFF1F5F9),
          'text': AppTheme.textMedium,
          'border': const Color(0xFFE2E8F0),
        };
    }
  }

  String _formatDateTime(dynamic dateStr) {
    if (dateStr == null) return '-';
    try {
      final dt = DateTime.parse(dateStr.toString());
      return DateFormat('dd/MM/yyyy HH:mm').format(dt);
    } catch (_) {
      return dateStr.toString();
    }
  }
}
