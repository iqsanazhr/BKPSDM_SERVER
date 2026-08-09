import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../services/api_service.dart';
import '../theme/app_theme.dart';

enum CalendarViewMode { monthly, weekly, daily }

class CalendarScreen extends StatefulWidget {
  const CalendarScreen({super.key});

  @override
  State<CalendarScreen> createState() => _CalendarScreenState();
}

class _CalendarScreenState extends State<CalendarScreen> {
  late DateTime _selectedDate;
  late DateTime _focusedMonth;
  CalendarViewMode _viewMode = CalendarViewMode.monthly;

  bool _isLoading = true;
  List<dynamic> _allEvents = [];
  String _selectedFilter = 'all';

  @override
  void initState() {
    super.initState();
    final now = DateTime.now();
    _selectedDate = DateTime(now.year, now.month, now.day);
    _focusedMonth = DateTime(now.year, now.month, 1);
    fetchEvents();
  }

  Future<void> fetchEvents() async {
    setState(() => _isLoading = true);
    try {
      final res = await ApiService.getCalendarEvents();
      if (res['success'] == true && res['data'] != null) {
        setState(() {
          _allEvents = res['data'];
        });
      }
    } catch (_) {}
    if (mounted) setState(() => _isLoading = false);
  }

  List<dynamic> get _eventsForSelectedDate {
    return _allEvents.where((e) {
      if (e['waktu'] == null) return false;
      try {
        final dt = DateTime.parse(e['waktu']);
        final isSameDay = dt.year == _selectedDate.year &&
            dt.month == _selectedDate.month &&
            dt.day == _selectedDate.day;
        if (!isSameDay) return false;

        if (_selectedFilter == 'buku_tamu') {
          return e['type'] == 'buku_tamu';
        } else if (_selectedFilter == 'gmeet') {
          return e['type'] == 'gmeet';
        } else if (_selectedFilter == 'tatap_muka') {
          return e['type'] == 'tatap_muka';
        }
        return true;
      } catch (_) {
        return false;
      }
    }).toList();
  }

  List<dynamic> _getEventsForDate(DateTime date) {
    return _allEvents.where((e) {
      if (e['waktu'] == null) return false;
      try {
        final dt = DateTime.parse(e['waktu']);
        return dt.year == date.year && dt.month == date.month && dt.day == date.day;
      } catch (_) {
        return false;
      }
    }).toList();
  }

  String _getMonthName(int month) {
    const months = [
      'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    return months[month - 1];
  }

  @override
  Widget build(BuildContext context) {
    final dailyEvents = _eventsForSelectedDate;

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        backgroundColor: AppTheme.primaryRoyalBlue,
        elevation: 0,
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Kalender Janji Temu',
              style: GoogleFonts.outfit(fontWeight: FontWeight.w800, fontSize: 19, color: Colors.white),
            ),
            Text(
              'Jadwal Kunjungan & Pertemuan Staf',
              style: GoogleFonts.plusJakartaSans(fontSize: 11, color: const Color(0xFFBFDBFE), fontWeight: FontWeight.w500),
            ),
          ],
        ),
      ),
      body: Column(
        children: [
          // 1. Header Segmented View Switcher (Bulanan / Mingguan / Harian)
          Container(
            color: AppTheme.primaryRoyalBlue,
            padding: const EdgeInsets.fromLTRB(16, 4, 16, 16),
            child: Container(
              padding: const EdgeInsets.all(4),
              decoration: BoxDecoration(
                color: Colors.white.withOpacity(0.15),
                borderRadius: BorderRadius.circular(24),
              ),
              child: Row(
                children: [
                  _buildModeButton(CalendarViewMode.monthly, 'Bulanan'),
                  _buildModeButton(CalendarViewMode.weekly, 'Mingguan'),
                  _buildModeButton(CalendarViewMode.daily, 'Harian'),
                ],
              ),
            ),
          ),

          // 2. Main Interactive Calendar Card
          Expanded(
            child: SingleChildScrollView(
              padding: const EdgeInsets.fromLTRB(14, 14, 14, 95),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Calendar View Box based on selected mode
                  if (_viewMode == CalendarViewMode.monthly) ...[
                    _buildMonthlyCardView(),
                  ] else if (_viewMode == CalendarViewMode.weekly) ...[
                    _buildWeeklyCardView(),
                  ] else ...[
                    _buildDailyCardView(),
                  ],

                  const SizedBox(height: 16),

                  // Category Filter Chips Row
                  SingleChildScrollView(
                    scrollDirection: Axis.horizontal,
                    child: Row(
                      children: [
                        _buildFilterTab('all', 'Semua Event'),
                        _buildFilterTab('buku_tamu', 'Buku Tamu'),
                        _buildFilterTab('gmeet', 'Google Meet'),
                        _buildFilterTab('tatap_muka', 'Tatap Muka'),
                      ],
                    ),
                  ),

                  const SizedBox(height: 16),

                  // Selected Date Title Row
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        'Agenda ${_selectedDate.day} ${_getMonthName(_selectedDate.month)} ${_selectedDate.year}',
                        style: GoogleFonts.outfit(
                          fontSize: 16,
                          fontWeight: FontWeight.w800,
                          color: AppTheme.textDark,
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 3),
                        decoration: BoxDecoration(
                          color: AppTheme.lightBlueBg,
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Text(
                          '${dailyEvents.length} Agenda',
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 11,
                            fontWeight: FontWeight.w800,
                            color: AppTheme.primaryRoyalBlue,
                          ),
                        ),
                      ),
                    ],
                  ),

                  const SizedBox(height: 10),

                  // Agenda Items List
                  _isLoading
                      ? const Padding(
                          padding: EdgeInsets.all(32),
                          child: Center(child: CircularProgressIndicator(color: AppTheme.primaryRoyalBlue)),
                        )
                      : dailyEvents.isEmpty
                          ? Container(
                              width: double.infinity,
                              padding: const EdgeInsets.symmetric(vertical: 32, horizontal: 16),
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(18),
                                border: Border.all(color: const Color(0xFFE2E8F0)),
                              ),
                              child: Column(
                                children: [
                                  const Icon(Icons.event_note_rounded, size: 40, color: AppTheme.textLight),
                                  const SizedBox(height: 10),
                                  Text(
                                    'Tidak Ada Agenda Pertemuan',
                                    style: GoogleFonts.outfit(
                                      fontSize: 15,
                                      fontWeight: FontWeight.w800,
                                      color: AppTheme.textDark,
                                    ),
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    'Pilih tanggal lain untuk melihat jadwal janji temu',
                                    style: GoogleFonts.plusJakartaSans(
                                      fontSize: 12,
                                      color: AppTheme.textMuted,
                                    ),
                                  ),
                                ],
                              ),
                            )
                          : Column(
                              children: dailyEvents.map((e) => _buildEventCard(e)).toList(),
                            ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildModeButton(CalendarViewMode mode, String label) {
    final isSelected = _viewMode == mode;
    return Expanded(
      child: GestureDetector(
        onTap: () => setState(() => _viewMode = mode),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 200),
          padding: const EdgeInsets.symmetric(vertical: 8),
          decoration: BoxDecoration(
            color: isSelected ? Colors.white : Colors.transparent,
            borderRadius: BorderRadius.circular(20),
            boxShadow: isSelected
                ? [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.1),
                      blurRadius: 4,
                      offset: const Offset(0, 2),
                    )
                  ]
                : null,
          ),
          child: Center(
            child: Text(
              label,
              style: GoogleFonts.plusJakartaSans(
                fontSize: 12,
                fontWeight: isSelected ? FontWeight.w800 : FontWeight.w600,
                color: isSelected ? AppTheme.primaryRoyalBlue : Colors.white,
              ),
            ),
          ),
        ),
      ),
    );
  }

  // =========================================================
  // ELEGANT GOOGLE-CALENDAR STYLE MONTHLY CARD VIEW
  // =========================================================
  Widget _buildMonthlyCardView() {
    final firstDayOfMonth = DateTime(_focusedMonth.year, _focusedMonth.month, 1);
    final daysInMonth = DateTime(_focusedMonth.year, _focusedMonth.month + 1, 0).day;
    int startingWeekday = firstDayOfMonth.weekday; // 1 = Mon, 7 = Sun

    final today = DateTime.now();

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: AppTheme.softShadow,
        border: Border.all(color: const Color(0xFFE2E8F0)),
      ),
      padding: const EdgeInsets.all(16),
      child: Column(
        children: [
          // Month Navigation Header
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                '${_getMonthName(_focusedMonth.month)} ${_focusedMonth.year}',
                style: GoogleFonts.outfit(
                  fontSize: 17,
                  fontWeight: FontWeight.w800,
                  color: AppTheme.textDark,
                ),
              ),
              Row(
                children: [
                  InkWell(
                    onTap: () {
                      setState(() {
                        final now = DateTime.now();
                        _selectedDate = DateTime(now.year, now.month, now.day);
                        _focusedMonth = DateTime(now.year, now.month, 1);
                      });
                    },
                    borderRadius: BorderRadius.circular(12),
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                      decoration: BoxDecoration(
                        color: AppTheme.lightBlueBg,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Text(
                        'Hari Ini',
                        style: GoogleFonts.plusJakartaSans(
                          fontSize: 11,
                          fontWeight: FontWeight.w800,
                          color: AppTheme.primaryRoyalBlue,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 4),
                  IconButton(
                    icon: const Icon(Icons.chevron_left_rounded, color: AppTheme.textDark, size: 24),
                    onPressed: () {
                      setState(() {
                        _focusedMonth = DateTime(_focusedMonth.year, _focusedMonth.month - 1, 1);
                      });
                    },
                  ),
                  IconButton(
                    icon: const Icon(Icons.chevron_right_rounded, color: AppTheme.textDark, size: 24),
                    onPressed: () {
                      setState(() {
                        _focusedMonth = DateTime(_focusedMonth.year, _focusedMonth.month + 1, 1);
                      });
                    },
                  ),
                ],
              ),
            ],
          ),
          const SizedBox(height: 12),

          // Day Names Row
          Row(
            children: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']
                .map(
                  (day) => Expanded(
                    child: Center(
                      child: Text(
                        day,
                        style: GoogleFonts.plusJakartaSans(
                          fontSize: 11,
                          fontWeight: FontWeight.bold,
                          color: AppTheme.textMuted,
                        ),
                      ),
                    ),
                  ),
                )
                .toList(),
          ),
          const SizedBox(height: 8),

          // 7x5 Grid
          GridView.builder(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            itemCount: 35,
            gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
              crossAxisCount: 7,
              childAspectRatio: 1.0,
            ),
            itemBuilder: (ctx, idx) {
              final dayNumber = idx - (startingWeekday - 2);
              if (dayNumber < 1 || dayNumber > daysInMonth) {
                return Container();
              }

              final date = DateTime(_focusedMonth.year, _focusedMonth.month, dayNumber);
              final isSelected = date.year == _selectedDate.year &&
                  date.month == _selectedDate.month &&
                  date.day == _selectedDate.day;

              final isToday = date.year == today.year && date.month == today.month && date.day == today.day;
              final dayEvents = _getEventsForDate(date);

              return GestureDetector(
                onTap: () => setState(() => _selectedDate = date),
                child: AnimatedContainer(
                  duration: const Duration(milliseconds: 150),
                  margin: const EdgeInsets.all(2),
                  decoration: BoxDecoration(
                    color: isSelected
                        ? AppTheme.primaryRoyalBlue
                        : isToday
                            ? AppTheme.lightBlueBg
                            : Colors.transparent,
                    shape: BoxShape.circle,
                    border: isToday && !isSelected
                        ? Border.all(color: AppTheme.primaryRoyalBlue, width: 1.5)
                        : null,
                  ),
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Text(
                        '$dayNumber',
                        style: GoogleFonts.outfit(
                          fontSize: 13,
                          fontWeight: isSelected || isToday ? FontWeight.w800 : FontWeight.w600,
                          color: isSelected
                              ? Colors.white
                              : isToday
                                  ? AppTheme.primaryRoyalBlue
                                  : AppTheme.textDark,
                        ),
                      ),
                      if (dayEvents.isNotEmpty) ...[
                        const SizedBox(height: 2),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: dayEvents.take(2).map((e) {
                            return Container(
                              width: 4,
                              height: 4,
                              margin: const EdgeInsets.symmetric(horizontal: 1),
                              decoration: BoxDecoration(
                                shape: BoxShape.circle,
                                color: isSelected
                                    ? Colors.white
                                    : (e['type'] == 'buku_tamu'
                                        ? const Color(0xFFF59E0B)
                                        : AppTheme.primaryRoyalBlue),
                              ),
                            );
                          }).toList(),
                        ),
                      ],
                    ],
                  ),
                ),
              );
            },
          ),
        ],
      ),
    );
  }

  // =========================================================
  // WEEKLY CARD VIEW (7-DAY STRIP)
  // =========================================================
  Widget _buildWeeklyCardView() {
    final startOfWeek = _selectedDate.subtract(Duration(days: _selectedDate.weekday - 1));
    final weekDays = List.generate(7, (i) => startOfWeek.add(Duration(days: i)));

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: AppTheme.softShadow,
        border: Border.all(color: const Color(0xFFE2E8F0)),
      ),
      padding: const EdgeInsets.all(12),
      child: Row(
        children: weekDays.map((day) {
          final isSelected = day.year == _selectedDate.year &&
              day.month == _selectedDate.month &&
              day.day == _selectedDate.day;
          final dayName = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'][day.weekday - 1];
          final events = _getEventsForDate(day);

          return Expanded(
            child: GestureDetector(
              onTap: () => setState(() => _selectedDate = day),
              child: AnimatedContainer(
                duration: const Duration(milliseconds: 150),
                padding: const EdgeInsets.symmetric(vertical: 12),
                margin: const EdgeInsets.symmetric(horizontal: 2),
                decoration: BoxDecoration(
                  color: isSelected ? AppTheme.primaryRoyalBlue : const Color(0xFFF8FAFC),
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(
                    color: isSelected ? AppTheme.primaryRoyalBlue : const Color(0xFFE2E8F0),
                  ),
                ),
                child: Column(
                  children: [
                    Text(
                      dayName,
                      style: GoogleFonts.plusJakartaSans(
                        fontSize: 10,
                        fontWeight: FontWeight.bold,
                        color: isSelected ? Colors.white70 : AppTheme.textMedium,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      '${day.day}',
                      style: GoogleFonts.outfit(
                        fontSize: 15,
                        fontWeight: FontWeight.w900,
                        color: isSelected ? Colors.white : AppTheme.textDark,
                      ),
                    ),
                    if (events.isNotEmpty) ...[
                      const SizedBox(height: 4),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 1),
                        decoration: BoxDecoration(
                          color: isSelected ? Colors.white.withOpacity(0.25) : AppTheme.lightBlueBg,
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(
                          '${events.length}',
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 9,
                            fontWeight: FontWeight.w900,
                            color: isSelected ? Colors.white : AppTheme.primaryRoyalBlue,
                          ),
                        ),
                      ),
                    ],
                  ],
                ),
              ),
            ),
          );
        }).toList(),
      ),
    );
  }

  // =========================================================
  // DAILY CARD VIEW
  // =========================================================
  Widget _buildDailyCardView() {
    final dayName = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'][_selectedDate.weekday - 1];
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: AppTheme.softShadow,
        border: Border.all(color: const Color(0xFFE2E8F0)),
      ),
      padding: const EdgeInsets.all(16),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.all(10),
                decoration: BoxDecoration(
                  color: AppTheme.lightBlueBg,
                  borderRadius: BorderRadius.circular(14),
                ),
                child: const Icon(Icons.today_rounded, color: AppTheme.primaryRoyalBlue, size: 22),
              ),
              const SizedBox(width: 12),
              Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    '$dayName, ${_selectedDate.day} ${_getMonthName(_selectedDate.month)} ${_selectedDate.year}',
                    style: GoogleFonts.outfit(fontSize: 15, fontWeight: FontWeight.w800, color: AppTheme.textDark),
                  ),
                  Text(
                    'Jadwal pertemuan harian staf',
                    style: GoogleFonts.plusJakartaSans(fontSize: 11, color: AppTheme.textMuted),
                  ),
                ],
              ),
            ],
          ),
          IconButton(
            icon: const Icon(Icons.calendar_month_outlined, color: AppTheme.primaryRoyalBlue),
            onPressed: () async {
              final picked = await showDatePicker(
                context: context,
                initialDate: _selectedDate,
                firstDate: DateTime(2025),
                lastDate: DateTime(2030),
              );
              if (picked != null) {
                setState(() {
                  _selectedDate = picked;
                  _focusedMonth = DateTime(picked.year, picked.month, 1);
                });
              }
            },
          ),
        ],
      ),
    );
  }

  Widget _buildFilterTab(String val, String label) {
    final isSelected = _selectedFilter == val;
    return Padding(
      padding: const EdgeInsets.only(right: 6),
      child: InkWell(
        onTap: () => setState(() => _selectedFilter = val),
        borderRadius: BorderRadius.circular(20),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 7),
          decoration: BoxDecoration(
            color: isSelected ? AppTheme.primaryRoyalBlue : Colors.white,
            borderRadius: BorderRadius.circular(20),
            border: Border.all(color: isSelected ? AppTheme.primaryRoyalBlue : const Color(0xFFE2E8F0)),
            boxShadow: isSelected ? AppTheme.softShadow : null,
          ),
          child: Text(
            label,
            style: GoogleFonts.plusJakartaSans(
              color: isSelected ? Colors.white : AppTheme.textMedium,
              fontWeight: isSelected ? FontWeight.w800 : FontWeight.w600,
              fontSize: 12,
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildEventCard(Map<String, dynamic> event) {
    String timeStr = '-';
    try {
      final dt = DateTime.parse(event['waktu']);
      timeStr = '${dt.hour.toString().padLeft(2, '0')}:${dt.minute.toString().padLeft(2, '0')} WIB';
    } catch (_) {}

    Color badgeBg;
    Color badgeText;
    String badgeLabel;

    switch (event['type']) {
      case 'buku_tamu':
        badgeBg = const Color(0xFFEFF6FF);
        badgeText = AppTheme.primaryRoyalBlue;
        badgeLabel = 'Buku Tamu';
        break;
      case 'gmeet':
        badgeBg = const Color(0xFFF0F7FF);
        badgeText = const Color(0xFF1E3B8A);
        badgeLabel = 'Google Meet';
        break;
      case 'tatap_muka':
        badgeBg = const Color(0xFFF8FAFC);
        badgeText = AppTheme.textDark;
        badgeLabel = 'Tatap Muka';
        break;
      default:
        badgeBg = const Color(0xFFEFF6FF);
        badgeText = AppTheme.primaryRoyalBlue;
        badgeLabel = 'Janji Temu';
    }

    return Container(
      margin: const EdgeInsets.only(bottom: 10),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: AppTheme.softShadow,
        border: Border.all(color: const Color(0xFFF1F5F9), width: 1.5),
      ),
      child: InkWell(
        borderRadius: BorderRadius.circular(16),
        onTap: () => _showEventDetail(event),
        child: Padding(
          padding: const EdgeInsets.all(14),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 3),
                        decoration: BoxDecoration(
                          color: badgeBg,
                          borderRadius: BorderRadius.circular(8),
                          border: Border.all(color: const Color(0xFFDBEAFE)),
                        ),
                        child: Text(
                          badgeLabel,
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 10,
                            fontWeight: FontWeight.w800,
                            color: badgeText,
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Text(
                        event['kode_tiket'] ?? '',
                        style: GoogleFonts.firaCode(
                          fontSize: 10,
                          fontWeight: FontWeight.bold,
                          color: AppTheme.primaryRoyalBlue,
                        ),
                      ),
                    ],
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                    decoration: BoxDecoration(
                      color: AppTheme.lightBlueBg,
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: Row(
                      children: [
                        const Icon(Icons.access_time_rounded, size: 12, color: AppTheme.primaryRoyalBlue),
                        const SizedBox(width: 4),
                        Text(
                          timeStr,
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 11,
                            fontWeight: FontWeight.bold,
                            color: AppTheme.primaryRoyalBlue,
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 10),
              Text(
                event['nama_pemohon'] ?? '-',
                style: GoogleFonts.outfit(
                  fontSize: 15,
                  fontWeight: FontWeight.w800,
                  color: AppTheme.textDark,
                ),
              ),
              Text(
                'Instansi: ${event['instansi'] ?? "-"}',
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 11,
                  color: AppTheme.textMuted,
                  fontWeight: FontWeight.w500,
                ),
              ),
              const SizedBox(height: 8),
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(10),
                decoration: BoxDecoration(
                  color: const Color(0xFFF8FAFC),
                  borderRadius: BorderRadius.circular(10),
                  border: Border.all(color: const Color(0xFFE2E8F0)),
                ),
                child: Text(
                  'Keperluan: ${event['keperluan'] ?? "-"}',
                  style: GoogleFonts.plusJakartaSans(
                    fontSize: 11,
                    fontWeight: FontWeight.w600,
                    color: AppTheme.textDark,
                  ),
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  void _showEventDetail(Map<String, dynamic> event) {
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      builder: (ctx) => Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Detail Janji Temu',
                  style: GoogleFonts.outfit(fontSize: 18, fontWeight: FontWeight.bold, color: AppTheme.textDark),
                ),
                IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(ctx)),
              ],
            ),
            const SizedBox(height: 12),
            Text('Nama Pemohon: ${event['nama_pemohon']}', style: GoogleFonts.plusJakartaSans(fontWeight: FontWeight.bold, fontSize: 14)),
            Text('Instansi OPD: ${event['instansi']}', style: GoogleFonts.plusJakartaSans(fontSize: 13, color: AppTheme.textMuted)),
            Text('No WhatsApp: ${event['no_hp']}', style: GoogleFonts.plusJakartaSans(fontSize: 13, color: AppTheme.textMuted)),
            const SizedBox(height: 10),
            Text('Keperluan Kunjungan:', style: GoogleFonts.plusJakartaSans(fontWeight: FontWeight.bold, fontSize: 13)),
            Text('${event['keperluan']}', style: GoogleFonts.plusJakartaSans(fontSize: 13)),
            if (event['link_gmeet'] != null && event['link_gmeet'].toString().isNotEmpty) ...[
              const SizedBox(height: 14),
              SelectableText('Link GMeet: ${event['link_gmeet']}', style: GoogleFonts.plusJakartaSans(fontSize: 13, color: AppTheme.primaryRoyalBlue, fontWeight: FontWeight.bold)),
            ],
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }
}
