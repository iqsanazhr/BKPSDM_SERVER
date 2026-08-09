import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import '../theme/app_theme.dart';
import '../services/api_service.dart';
import '../widgets/glass_notification.dart';

class CreateKunjunganScreen extends StatefulWidget {
  const CreateKunjunganScreen({super.key});

  @override
  State<CreateKunjunganScreen> createState() => _CreateKunjunganScreenState();
}

class _CreateKunjunganScreenState extends State<CreateKunjunganScreen> {
  final _formKey = GlobalKey<FormState>();
  bool _isSubmitting = false;

  // Jenis Tamu
  String _jenisTamu = 'umum'; // terdaftar, asn, umum

  // Tamu Terdaftar
  int? _selectedTamuId;
  String? _selectedTamuLabel;
  List<Map<String, dynamic>> _tamuResults = [];
  final _tamuSearchController = TextEditingController();
  bool _isSearchingTamu = false;

  // Tamu Baru
  final _namaController = TextEditingController();
  final _nipController = TextEditingController();
  final _noHpController = TextEditingController();
  final _instansiController = TextEditingController();

  // Kunjungan
  String _jenisKunjungan = 'konsultasi'; // konsultasi, pengaduan
  final _keperluanController = TextEditingController();
  DateTime _waktuDiajukan = DateTime.now();

  // Masalah (Kelola Masalah)
  List<Map<String, dynamic>> _masalahs = [];
  int? _selectedMasalahId;

  // Pengaduan
  List<Map<String, dynamic>> _kategoriPengaduan = [];
  int? _selectedKategoriId;
  final _isiAduanController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _loadMasalah();
    _loadKategoriPengaduan();
  }

  @override
  void dispose() {
    _tamuSearchController.dispose();
    _namaController.dispose();
    _nipController.dispose();
    _noHpController.dispose();
    _instansiController.dispose();
    _keperluanController.dispose();
    _isiAduanController.dispose();
    super.dispose();
  }

  Future<void> _loadMasalah() async {
    try {
      final masalahs = await ApiService.getMasalah();
      setState(() => _masalahs = masalahs);
    } catch (_) {}
  }

  Future<void> _loadKategoriPengaduan() async {
    if (_kategoriPengaduan.isNotEmpty) return;
    try {
      final kategoris = await ApiService.getKategoriPengaduan();
      setState(() => _kategoriPengaduan = kategoris);
    } catch (_) {}
  }

  Future<void> _searchTamu(String query) async {
    if (query.length < 2) {
      setState(() => _tamuResults = []);
      return;
    }
    setState(() => _isSearchingTamu = true);
    try {
      final results = await ApiService.searchTamu(query);
      setState(() => _tamuResults = results);
    } catch (_) {}
    setState(() => _isSearchingTamu = false);
  }

  Future<void> _pickDateTime() async {
    final date = await showDatePicker(
      context: context,
      initialDate: _waktuDiajukan,
      firstDate: DateTime.now().subtract(const Duration(hours: 1)),
      lastDate: DateTime.now().add(const Duration(days: 365)),
      builder: (ctx, child) => Theme(
        data: Theme.of(ctx).copyWith(colorScheme: const ColorScheme.light(primary: AppTheme.primaryRoyalBlue)),
        child: child!,
      ),
    );
    if (date == null) return;

    if (!mounted) return;
    final time = await showTimePicker(
      context: context,
      initialTime: TimeOfDay.fromDateTime(_waktuDiajukan),
      builder: (ctx, child) => Theme(
        data: Theme.of(ctx).copyWith(colorScheme: const ColorScheme.light(primary: AppTheme.primaryRoyalBlue)),
        child: child!,
      ),
    );
    if (time == null) return;

    setState(() {
      _waktuDiajukan = DateTime(date.year, date.month, date.day, time.hour, time.minute);
    });
  }

  Future<void> _submitForm() async {
    if (!_formKey.currentState!.validate()) return;

    if (_selectedMasalahId == null) {
      GlassNotification.show(context, message: 'Pilih Masalah / Topik Kunjungan terlebih dahulu.', type: GlassType.warning);
      return;
    }

    if (_jenisTamu == 'terdaftar' && _selectedTamuId == null) {
      GlassNotification.show(context, message: 'Pilih tamu terdaftar terlebih dahulu.', type: GlassType.warning);
      return;
    }

    if (_jenisKunjungan == 'pengaduan' && _selectedKategoriId == null) {
      GlassNotification.show(context, message: 'Pilih kategori pengaduan terlebih dahulu.', type: GlassType.warning);
      return;
    }

    setState(() => _isSubmitting = true);

    try {
      final result = await ApiService.storeCheckin(
        jenisTamu: _jenisTamu,
        tamuId: _jenisTamu == 'terdaftar' ? _selectedTamuId : null,
        nama: _jenisTamu != 'terdaftar' ? _namaController.text : null,
        nip: _jenisTamu == 'asn' ? _nipController.text : null,
        noHp: _noHpController.text.isNotEmpty ? _noHpController.text : null,
        instansiOpd: _instansiController.text.isNotEmpty ? _instansiController.text : null,
        masalahId: _selectedMasalahId,
        keperluan: _jenisKunjungan == 'pengaduan' ? _isiAduanController.text : _keperluanController.text,
        jenisKunjungan: _jenisKunjungan,
        waktuDiajukan: DateFormat('yyyy-MM-dd HH:mm:ss').format(_waktuDiajukan),
        kategoriId: _jenisKunjungan == 'pengaduan' ? _selectedKategoriId : null,
        isiAduan: _jenisKunjungan == 'pengaduan' ? _isiAduanController.text : null,
      );

      if (!mounted) return;

      if (result['success'] == true) {
        GlassNotification.show(
          context,
          message: '✅ ${result['message'] ?? 'Kunjungan berhasil dibuat!'}',
          type: GlassType.success,
        );
        Navigator.pop(context, true); // Return true to trigger refresh
      } else {
        GlassNotification.show(
          context,
          message: result['message'] ?? 'Gagal membuat kunjungan.',
          type: GlassType.error,
        );
      }
    } catch (e) {
      if (mounted) {
        GlassNotification.show(context, message: 'Gagal menghubungi server: $e', type: GlassType.error);
      }
    } finally {
      if (mounted) setState(() => _isSubmitting = false);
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
            Text('Registrasi Kunjungan Baru',
                style: GoogleFonts.outfit(fontWeight: FontWeight.w800, fontSize: 18, color: Colors.white)),
            Text('Check-In Tamu & Buat Aduan',
                style: GoogleFonts.plusJakartaSans(fontSize: 11, color: const Color(0xFFBFDBFE), fontWeight: FontWeight.w500)),
          ],
        ),
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            // ━━━ Section 1: Jenis Tamu ━━━
            _buildSectionTitle('1. Data Tamu', Icons.person_rounded),
            const SizedBox(height: 8),
            _buildCard(children: [
              Text('Jenis Tamu', style: _labelStyle()),
              const SizedBox(height: 8),
              Row(
                children: [
                  _buildRadioChip('Tamu Baru Umum', 'umum'),
                  const SizedBox(width: 8),
                  _buildRadioChip('ASN Baru', 'asn'),
                  const SizedBox(width: 8),
                  _buildRadioChip('Terdaftar', 'terdaftar'),
                ],
              ),
              const SizedBox(height: 16),

              // Tamu Terdaftar Search
              if (_jenisTamu == 'terdaftar') ...[
                TextFormField(
                  controller: _tamuSearchController,
                  decoration: _inputDecoration('Cari nama, NIP, atau No HP tamu...', Icons.search_rounded),
                  style: _inputStyle(),
                  onChanged: _searchTamu,
                ),
                if (_isSearchingTamu)
                  const Padding(
                    padding: EdgeInsets.all(8),
                    child: Center(child: CircularProgressIndicator(strokeWidth: 2, color: AppTheme.primaryRoyalBlue)),
                  ),
                if (_tamuResults.isNotEmpty)
                  Container(
                    margin: const EdgeInsets.only(top: 8),
                    decoration: BoxDecoration(
                      color: const Color(0xFFF8FAFC),
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: const Color(0xFFE2E8F0)),
                    ),
                    child: Column(
                      children: _tamuResults.map((t) {
                        final isSelected = _selectedTamuId == t['id'];
                        return ListTile(
                          dense: true,
                          selected: isSelected,
                          selectedTileColor: AppTheme.lightBlueBg,
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                          leading: CircleAvatar(
                            radius: 16,
                            backgroundColor: isSelected ? AppTheme.primaryRoyalBlue : const Color(0xFFE2E8F0),
                            child: Text(
                              (t['nama'] ?? 'T').toString().substring(0, 1).toUpperCase(),
                              style: GoogleFonts.outfit(fontSize: 12, fontWeight: FontWeight.w800, color: isSelected ? Colors.white : AppTheme.textDark),
                            ),
                          ),
                          title: Text(t['nama'] ?? '-', style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700)),
                          subtitle: Text('${t['instansi_opd'] ?? '-'} • ${t['no_hp'] ?? '-'}',
                              style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted)),
                          trailing: isSelected ? const Icon(Icons.check_circle_rounded, color: AppTheme.primaryRoyalBlue, size: 20) : null,
                          onTap: () {
                            setState(() {
                              _selectedTamuId = t['id'];
                              _selectedTamuLabel = t['nama'];
                              _instansiController.text = t['instansi_opd']?.toString() ?? '';
                              _noHpController.text = t['no_hp']?.toString() ?? '';
                              _tamuSearchController.text = t['nama']?.toString() ?? '';
                              _tamuResults = []; // Auto close search dropdown on selection
                            });
                          },
                        );
                      }).toList(),
                    ),
                  ),
                if (_selectedTamuLabel != null)
                  Padding(
                    padding: const EdgeInsets.only(top: 8),
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                      decoration: BoxDecoration(color: const Color(0xFFECFDF5), borderRadius: BorderRadius.circular(10)),
                      child: Row(
                        children: [
                          const Icon(Icons.check_circle_rounded, color: Color(0xFF059669), size: 18),
                          const SizedBox(width: 8),
                          Expanded(
                            child: Text(
                              'Terpilih: $_selectedTamuLabel',
                              style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w700, color: const Color(0xFF059669)),
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                          InkWell(
                            onTap: () {
                              setState(() {
                                _selectedTamuId = null;
                                _selectedTamuLabel = null;
                                _tamuSearchController.clear();
                                _tamuResults = [];
                              });
                            },
                            child: const Padding(
                              padding: EdgeInsets.all(4.0),
                              child: Icon(Icons.close_rounded, color: Color(0xFF059669), size: 16),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
              ],

              // Tamu Baru
              if (_jenisTamu != 'terdaftar') ...[
                TextFormField(
                  controller: _namaController,
                  decoration: _inputDecoration('Nama Lengkap *', Icons.person_outline_rounded),
                  style: _inputStyle(),
                  validator: (v) => (v == null || v.isEmpty) ? 'Nama wajib diisi' : null,
                ),
                if (_jenisTamu == 'asn') ...[
                  const SizedBox(height: 12),
                  TextFormField(
                    controller: _nipController,
                    decoration: _inputDecoration('NIP', Icons.badge_outlined),
                    style: _inputStyle(),
                  ),
                ],
                const SizedBox(height: 12),
                TextFormField(
                  controller: _instansiController,
                  decoration: _inputDecoration('Instansi / OPD', Icons.business_outlined),
                  style: _inputStyle(),
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _noHpController,
                  decoration: _inputDecoration('No. HP / WhatsApp', Icons.phone_outlined),
                  style: _inputStyle(),
                  keyboardType: TextInputType.phone,
                ),
              ],
            ]),

            const SizedBox(height: 20),

            // ━━━ Section 2: Jenis Kunjungan ━━━
            _buildSectionTitle('2. Jenis Kunjungan', Icons.category_rounded),
            const SizedBox(height: 8),
            _buildCard(children: [
              Row(
                children: [
                  _buildKunjunganTypeChip('Konsultasi', 'konsultasi', Icons.forum_rounded, const Color(0xFF2563EB)),
                  const SizedBox(width: 10),
                  _buildKunjunganTypeChip('Pengaduan / Aduan', 'pengaduan', Icons.report_problem_rounded, const Color(0xFFDC2626)),
                ],
              ),
            ]),

            const SizedBox(height: 20),

            // ━━━ Section 3: Tujuan Kunjungan ━━━
            _buildSectionTitle('3. Tujuan Kunjungan', Icons.location_city_rounded),
            const SizedBox(height: 8),
            _buildCard(children: [
              Text('Pilih Masalah / Kategori Layanan *', style: _labelStyle()),
              const SizedBox(height: 8),
              DropdownButtonFormField<int>(
                value: _selectedMasalahId,
                isExpanded: true,
                decoration: _inputDecoration('Pilih Masalah / Topik Konsultasi', Icons.help_outline_rounded),
                style: _inputStyle(),
                items: _masalahs.map((m) {
                  final bidangName = m['bidang'] != null ? ' (${m['bidang']['nama_bidang']})' : '';
                  return DropdownMenuItem<int>(
                    value: m['id'],
                    child: Text(
                      '${m['nama_kategori'] ?? '-'}$bidangName',
                      style: _inputStyle(),
                      overflow: TextOverflow.ellipsis,
                      maxLines: 1,
                    ),
                  );
                }).toList(),
                onChanged: (val) => setState(() => _selectedMasalahId = val),
                validator: (v) => v == null ? 'Wajib memilih masalah' : null,
              ),
              const SizedBox(height: 4),
              Text(
                '💡 Bidang & Staf terkait ditentukan otomatis sesuai masalah yang dipilih.',
                style: GoogleFonts.plusJakartaSans(fontSize: 10, color: AppTheme.textMuted),
              ),
              if (_jenisKunjungan == 'konsultasi') ...[
                const SizedBox(height: 12),
                TextFormField(
                  controller: _keperluanController,
                  decoration: _inputDecoration('Keperluan *', Icons.notes_rounded),
                  style: _inputStyle(),
                  maxLines: 2,
                  validator: (v) => (_jenisKunjungan == 'konsultasi' && (v == null || v.isEmpty)) ? 'Keperluan wajib diisi' : null,
                ),
              ],
              const SizedBox(height: 12),
              Text('Waktu Pertemuan *', style: _labelStyle()),
              const SizedBox(height: 8),
              InkWell(
                onTap: _pickDateTime,
                borderRadius: BorderRadius.circular(14),
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
                  decoration: BoxDecoration(
                    color: const Color(0xFFF8FAFC),
                    borderRadius: BorderRadius.circular(14),
                    border: Border.all(color: const Color(0xFFE2E8F0)),
                  ),
                  child: Row(
                    children: [
                      const Icon(Icons.calendar_month_rounded, color: AppTheme.primaryRoyalBlue, size: 20),
                      const SizedBox(width: 10),
                      Text(
                        DateFormat('dd/MM/yyyy, HH:mm').format(_waktuDiajukan),
                        style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark),
                      ),
                      const Spacer(),
                      const Icon(Icons.edit_calendar_rounded, color: AppTheme.textMuted, size: 18),
                    ],
                  ),
                ),
              ),
            ]),

            // ━━━ Section 4: Data Pengaduan (conditional) ━━━
            if (_jenisKunjungan == 'pengaduan') ...[
              const SizedBox(height: 20),
              _buildSectionTitle('4. Data Pengaduan', Icons.report_rounded),
              const SizedBox(height: 8),
              _buildCard(children: [
                Text('Kategori Aduan *', style: _labelStyle()),
                const SizedBox(height: 8),
                DropdownButtonFormField<int>(
                  value: _selectedKategoriId,
                  isExpanded: true,
                  decoration: _inputDecoration('Pilih Kategori', Icons.label_outlined),
                  style: _inputStyle(),
                  items: _kategoriPengaduan.map((k) => DropdownMenuItem<int>(
                    value: k['id'],
                    child: Text(
                      k['nama_kategori'] ?? k['nama'] ?? '-',
                      style: _inputStyle(),
                      overflow: TextOverflow.ellipsis,
                      maxLines: 1,
                    ),
                  )).toList(),
                  onChanged: (val) => setState(() => _selectedKategoriId = val),
                  validator: (v) => v == null ? 'Wajib dipilih' : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _isiAduanController,
                  decoration: _inputDecoration('Isi Aduan / Kronologi *', Icons.description_outlined),
                  style: _inputStyle(),
                  maxLines: 4,
                  validator: (v) => (v == null || v.isEmpty) ? 'Isi aduan wajib diisi' : null,
                ),
              ]),
            ],

            const SizedBox(height: 28),

            // ━━━ Submit Button ━━━
            SizedBox(
              width: double.infinity,
              height: 54,
              child: ElevatedButton.icon(
                onPressed: _isSubmitting ? null : _submitForm,
                style: ElevatedButton.styleFrom(
                  backgroundColor: AppTheme.primaryRoyalBlue,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                  elevation: 0,
                ),
                icon: _isSubmitting
                    ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                    : const Icon(Icons.check_circle_rounded),
                label: Text(
                  _isSubmitting ? 'Memproses...' : 'Buat Kunjungan & Check-In',
                  style: GoogleFonts.plusJakartaSans(fontSize: 15, fontWeight: FontWeight.w800),
                ),
              ),
            ),
            const SizedBox(height: 40),
          ],
        ),
      ),
    );
  }

  // ━━━ UI Helper Widgets ━━━

  Widget _buildSectionTitle(String title, IconData icon) {
    return Row(
      children: [
        Container(
          padding: const EdgeInsets.all(6),
          decoration: BoxDecoration(color: AppTheme.lightBlueBg, borderRadius: BorderRadius.circular(8)),
          child: Icon(icon, size: 18, color: AppTheme.primaryRoyalBlue),
        ),
        const SizedBox(width: 10),
        Text(title, style: GoogleFonts.outfit(fontSize: 16, fontWeight: FontWeight.w800, color: AppTheme.textDark)),
      ],
    );
  }

  Widget _buildCard({required List<Widget> children}) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: const Color(0xFFE2E8F0)),
        boxShadow: AppTheme.softShadow,
      ),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: children),
    );
  }

  Widget _buildRadioChip(String label, String value) {
    final isSelected = _jenisTamu == value;
    return Expanded(
      child: InkWell(
        onTap: () => setState(() {
          _jenisTamu = value;
          _selectedTamuId = null;
          _selectedTamuLabel = null;
          _tamuResults = [];
          _tamuSearchController.clear();
        }),
        borderRadius: BorderRadius.circular(12),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 200),
          padding: const EdgeInsets.symmetric(vertical: 10),
          decoration: BoxDecoration(
            color: isSelected ? AppTheme.primaryRoyalBlue : const Color(0xFFF8FAFC),
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: isSelected ? AppTheme.primaryRoyalBlue : const Color(0xFFE2E8F0)),
          ),
          child: Center(
            child: Text(
              label,
              style: GoogleFonts.plusJakartaSans(
                fontSize: 11,
                fontWeight: FontWeight.w700,
                color: isSelected ? Colors.white : AppTheme.textDark,
              ),
              textAlign: TextAlign.center,
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildKunjunganTypeChip(String label, String value, IconData icon, Color color) {
    final isSelected = _jenisKunjungan == value;
    return Expanded(
      child: InkWell(
        onTap: () {
          setState(() => _jenisKunjungan = value);
          if (value == 'pengaduan') _loadKategoriPengaduan();
        },
        borderRadius: BorderRadius.circular(14),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 200),
          padding: const EdgeInsets.symmetric(vertical: 14),
          decoration: BoxDecoration(
            color: isSelected ? color.withOpacity(0.1) : const Color(0xFFF8FAFC),
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: isSelected ? color : const Color(0xFFE2E8F0), width: isSelected ? 2 : 1),
          ),
          child: Column(
            children: [
              Icon(icon, size: 24, color: isSelected ? color : AppTheme.textMuted),
              const SizedBox(height: 6),
              Text(
                label,
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 12,
                  fontWeight: isSelected ? FontWeight.w800 : FontWeight.w600,
                  color: isSelected ? color : AppTheme.textDark,
                ),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      ),
    );
  }

  InputDecoration _inputDecoration(String hint, IconData icon) {
    return InputDecoration(
      hintText: hint,
      hintStyle: GoogleFonts.plusJakartaSans(color: AppTheme.textLight, fontSize: 13),
      prefixIcon: Icon(icon, color: AppTheme.primaryRoyalBlue, size: 20),
      contentPadding: const EdgeInsets.symmetric(vertical: 12, horizontal: 14),
      fillColor: const Color(0xFFF8FAFC),
      filled: true,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(14), borderSide: const BorderSide(color: Color(0xFFE2E8F0))),
      enabledBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(14), borderSide: const BorderSide(color: Color(0xFFE2E8F0))),
      focusedBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(14), borderSide: const BorderSide(color: AppTheme.primaryRoyalBlue, width: 1.5)),
      errorBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(14), borderSide: const BorderSide(color: Color(0xFFEF4444))),
    );
  }

  TextStyle _labelStyle() => GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w700, color: AppTheme.textDark);
  TextStyle _inputStyle() => GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w600, color: AppTheme.textDark);
}
