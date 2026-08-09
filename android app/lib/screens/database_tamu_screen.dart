import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:url_launcher/url_launcher.dart';
import '../theme/app_theme.dart';
import '../services/api_service.dart';

class DatabaseTamuScreen extends StatefulWidget {
  const DatabaseTamuScreen({super.key});

  @override
  State<DatabaseTamuScreen> createState() => _DatabaseTamuScreenState();
}

class _DatabaseTamuScreenState extends State<DatabaseTamuScreen> {
  final _searchController = TextEditingController();
  List<Map<String, dynamic>> _tamuList = [];
  bool _isLoading = true;
  int _totalCount = 0;

  @override
  void initState() {
    super.initState();
    _fetchDatabaseTamu();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _fetchDatabaseTamu({String? search}) async {
    setState(() => _isLoading = true);
    try {
      final res = await ApiService.getDatabaseTamu(search: search);
      if (res['success'] == true && res['data'] != null) {
        final dataObj = res['data'];
        final List items = dataObj['data'] ?? [];
        setState(() {
          _tamuList = List<Map<String, dynamic>>.from(items);
          _totalCount = dataObj['total'] ?? _tamuList.length;
        });
      }
    } catch (_) {}
    if (mounted) setState(() => _isLoading = false);
  }

  Future<void> _launchWhatsApp(String noHp) async {
    final cleanPhone = noHp.replaceAll(RegExp(r'[^\d+]'), '');
    final formattedPhone = cleanPhone.startsWith('0') ? '62${cleanPhone.substring(1)}' : cleanPhone;
    final url = Uri.parse('https://wa.me/$formattedPhone');
    if (await canLaunchUrl(url)) {
      await launchUrl(url, mode: LaunchMode.externalApplication);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        backgroundColor: AppTheme.primaryRoyalBlue,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new_rounded, size: 20),
          onPressed: () => Navigator.pop(context),
        ),
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Database Tamu Terdaftar',
                style: GoogleFonts.outfit(fontWeight: FontWeight.w800, fontSize: 18, color: Colors.white)),
            Text('Direktori Master Data Tamu & ASN',
                style: GoogleFonts.plusJakartaSans(fontSize: 11, color: const Color(0xFFBFDBFE), fontWeight: FontWeight.w500)),
          ],
        ),
      ),
      body: Column(
        children: [
          // Search & Summary Header Card
          Container(
            color: AppTheme.primaryRoyalBlue,
            padding: const EdgeInsets.fromLTRB(16, 4, 16, 16),
            child: Column(
              children: [
                TextField(
                  controller: _searchController,
                  style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w600),
                  decoration: InputDecoration(
                    hintText: 'Cari nama, NIP, instansi, atau no. HP...',
                    hintStyle: GoogleFonts.plusJakartaSans(color: AppTheme.textLight, fontSize: 13),
                    prefixIcon: const Icon(Icons.search_rounded, color: AppTheme.primaryRoyalBlue, size: 20),
                    contentPadding: const EdgeInsets.symmetric(vertical: 10, horizontal: 16),
                    fillColor: Colors.white,
                    filled: true,
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(24), borderSide: BorderSide.none),
                    suffixIcon: _searchController.text.isNotEmpty
                        ? IconButton(
                            icon: const Icon(Icons.clear_rounded, color: AppTheme.textMuted, size: 18),
                            onPressed: () {
                              _searchController.clear();
                              _fetchDatabaseTamu();
                            },
                          )
                        : null,
                  ),
                  onSubmitted: (val) => _fetchDatabaseTamu(search: val),
                ),
                const SizedBox(height: 10),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      'Total Tamu Terdaftar: $_totalCount data',
                      style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w700, color: Colors.white),
                    ),
                    Text(
                      'Master Data',
                      style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w600, color: const Color(0xFFBFDBFE)),
                    ),
                  ],
                ),
              ],
            ),
          ),

          // List Data Tamu
          Expanded(
            child: RefreshIndicator(
              color: AppTheme.primaryRoyalBlue,
              onRefresh: () => _fetchDatabaseTamu(search: _searchController.text),
              child: _isLoading
                  ? const Center(child: CircularProgressIndicator(color: AppTheme.primaryRoyalBlue))
                  : _tamuList.isEmpty
                      ? Center(
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Container(
                                padding: const EdgeInsets.all(16),
                                decoration: const BoxDecoration(color: AppTheme.lightBlueBg, shape: BoxShape.circle),
                                child: const Icon(Icons.badge_outlined, size: 40, color: AppTheme.primaryRoyalBlue),
                              ),
                              const SizedBox(height: 12),
                              Text('Tamu tidak ditemukan',
                                  style: GoogleFonts.outfit(fontSize: 16, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
                              const SizedBox(height: 4),
                              Text('Coba gunakan kata kunci pencarian yang lain',
                                  style: GoogleFonts.plusJakartaSans(fontSize: 12, color: AppTheme.textMuted)),
                            ],
                          ),
                        )
                      : ListView.builder(
                          padding: const EdgeInsets.fromLTRB(16, 16, 16, 95),
                          itemCount: _tamuList.length,
                          itemBuilder: (ctx, idx) {
                            final tamu = _tamuList[idx];
                            final nama = tamu['nama']?.toString() ?? '-';
                            final nip = tamu['nip']?.toString();
                            final instansi = tamu['instansi_opd']?.toString() ?? 'Masyarakat Umum / Non-ASN';
                            final noHp = tamu['no_hp']?.toString() ?? '-';
                            final email = tamu['email']?.toString() ?? '-';
                            final totalKunjungan = tamu['appointments_count'] ?? tamu['kunjungans_count'] ?? 0;

                            final isAsn = nip != null && nip.isNotEmpty && nip != '-';
                            final initials = nama.length >= 2 ? nama.substring(0, 2).toUpperCase() : 'TM';

                            return Container(
                              margin: const EdgeInsets.only(bottom: 12),
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(18),
                                border: Border.all(color: const Color(0xFFE2E8F0)),
                                boxShadow: AppTheme.softShadow,
                              ),
                              child: Padding(
                                padding: const EdgeInsets.all(16),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Row(
                                      children: [
                                        CircleAvatar(
                                          radius: 22,
                                          backgroundColor: isAsn ? const Color(0xFFEFF6FF) : const Color(0xFFF3E8FF),
                                          child: Text(
                                            initials,
                                            style: GoogleFonts.outfit(
                                              fontSize: 14,
                                              fontWeight: FontWeight.w800,
                                              color: isAsn ? AppTheme.primaryRoyalBlue : const Color(0xFF7E22CE),
                                            ),
                                          ),
                                        ),
                                        const SizedBox(width: 12),
                                        Expanded(
                                          child: Column(
                                            crossAxisAlignment: CrossAxisAlignment.start,
                                            children: [
                                              Row(
                                                children: [
                                                  Expanded(
                                                    child: Text(
                                                      nama,
                                                      style: GoogleFonts.outfit(fontSize: 15, fontWeight: FontWeight.w800, color: AppTheme.textDark),
                                                      maxLines: 1,
                                                      overflow: TextOverflow.ellipsis,
                                                    ),
                                                  ),
                                                  Container(
                                                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                                                    decoration: BoxDecoration(
                                                      color: isAsn ? const Color(0xFFDBEAFE) : const Color(0xFFF3E8FF),
                                                      borderRadius: BorderRadius.circular(10),
                                                    ),
                                                    child: Text(
                                                      isAsn ? 'ASN' : 'Umum',
                                                      style: GoogleFonts.plusJakartaSans(
                                                        fontSize: 10,
                                                        fontWeight: FontWeight.w800,
                                                        color: isAsn ? AppTheme.primaryRoyalBlue : const Color(0xFF7E22CE),
                                                      ),
                                                    ),
                                                  ),
                                                ],
                                              ),
                                              if (isAsn)
                                                Text('NIP: $nip',
                                                    style: GoogleFonts.firaCode(fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.primaryRoyalBlue)),
                                              Text(instansi,
                                                  style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted, fontWeight: FontWeight.w600),
                                                  maxLines: 1,
                                                  overflow: TextOverflow.ellipsis),
                                            ],
                                          ),
                                        ),
                                      ],
                                    ),
                                    const SizedBox(height: 12),
                                    Container(
                                      padding: const EdgeInsets.all(10),
                                      decoration: BoxDecoration(color: const Color(0xFFF8FAFC), borderRadius: BorderRadius.circular(12)),
                                      child: Column(
                                        children: [
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              Row(
                                                children: [
                                                  const Icon(Icons.phone_outlined, size: 14, color: AppTheme.textLight),
                                                  const SizedBox(width: 4),
                                                  Text(noHp, style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.textDark)),
                                                ],
                                              ),
                                              Row(
                                                children: [
                                                  const Icon(Icons.history_rounded, size: 14, color: AppTheme.primaryRoyalBlue),
                                                  const SizedBox(width: 4),
                                                  Text('$totalKunjungan x Kunjungan',
                                                      style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w700, color: AppTheme.primaryRoyalBlue)),
                                                ],
                                              ),
                                            ],
                                          ),
                                          if (email != '-' && email.isNotEmpty) ...[
                                            const SizedBox(height: 6),
                                            Row(
                                              children: [
                                                const Icon(Icons.email_outlined, size: 14, color: AppTheme.textLight),
                                                const SizedBox(width: 4),
                                                Expanded(
                                                  child: Text(
                                                    email,
                                                    style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.textMuted),
                                                    maxLines: 1,
                                                    overflow: TextOverflow.ellipsis,
                                                  ),
                                                ),
                                              ],
                                            ),
                                          ],
                                        ],
                                      ),
                                    ),
                                    if (noHp != '-' && noHp.isNotEmpty) ...[
                                      const SizedBox(height: 10),
                                      SizedBox(
                                        width: double.infinity,
                                        height: 36,
                                        child: OutlinedButton.icon(
                                          onPressed: () => _launchWhatsApp(noHp),
                                          style: OutlinedButton.styleFrom(
                                            foregroundColor: const Color(0xFF059669),
                                            side: const BorderSide(color: Color(0xFFA7F3D0)),
                                            backgroundColor: const Color(0xFFECFDF5),
                                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                                          ),
                                          icon: const Icon(Icons.chat_bubble_outline_rounded, size: 16),
                                          label: Text('Hubungi via WhatsApp',
                                              style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.w700)),
                                        ),
                                      ),
                                    ],
                                  ],
                                ),
                              ),
                            );
                          },
                        ),
            ),
          ),
        ],
      ),
    );
  }
}
