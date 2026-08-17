import 'dart:io';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:image_picker/image_picker.dart';
import '../models/message_model.dart';
import '../providers/auth_provider.dart';
import '../providers/konsultasi_provider.dart';
import '../theme/app_theme.dart';
import '../widgets/full_screen_image_viewer.dart';
import '../services/api_service.dart';
import '../widgets/glass_notification.dart';

class ChatRoomScreen extends StatefulWidget {
  final int konsultasiId;
  const ChatRoomScreen({super.key, required this.konsultasiId});

  @override
  State<ChatRoomScreen> createState() => _ChatRoomScreenState();
}

class _ChatRoomScreenState extends State<ChatRoomScreen> {
  final _messageController = TextEditingController();
  final ScrollController _scrollController = ScrollController();
  final ImagePicker _picker = ImagePicker();
  final List<File> _selectedFiles = [];
  bool _showTicketDetail = false;
  int _lastMessageCount = 0;
  bool _isFirstLoad = true;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      final provider = Provider.of<KonsultasiProvider>(context, listen: false);
      provider.startChatPolling(widget.konsultasiId);
    });
  }

  @override
  void dispose() {
    final provider = Provider.of<KonsultasiProvider>(context, listen: false);
    provider.clearActiveChat();
    _messageController.dispose();
    _scrollController.dispose();
    super.dispose();
  }

  bool _isNearBottom() {
    if (!_scrollController.hasClients) return true;
    final maxScroll = _scrollController.position.maxScrollExtent;
    final currentScroll = _scrollController.position.pixels;
    return (maxScroll - currentScroll) <= 150;
  }

  void _scrollToBottom({bool immediate = false}) {
    if (_scrollController.hasClients) {
      final target = _scrollController.position.maxScrollExtent;
      if (immediate) {
        _scrollController.jumpTo(target);
      } else {
        _scrollController.animateTo(
          target,
          duration: const Duration(milliseconds: 250),
          curve: Curves.easeOut,
        );
      }
    }
  }

  Future<void> _pickImages() async {
    final List<XFile> images = await _picker.pickMultiImage();
    if (images.isNotEmpty) {
      setState(() {
        _selectedFiles.addAll(images.map((e) => File(e.path)));
      });
    }
  }

  void _handleSend() async {
    final text = _messageController.text.trim();
    if (text.isEmpty && _selectedFiles.isEmpty) return;

    final provider = Provider.of<KonsultasiProvider>(context, listen: false);
    final filesToSend = List<File>.from(_selectedFiles);

    setState(() {
      _messageController.clear();
      _selectedFiles.clear();
    });

    final success = await provider.sendMessage(
      id: widget.konsultasiId,
      message: text,
      attachments: filesToSend,
    );

    if (success) {
      Future.delayed(const Duration(milliseconds: 300), () => _scrollToBottom());
    }
  }

  void _showScheduleModal() {
    final provider = Provider.of<KonsultasiProvider>(context, listen: false);
    final konsultasi = provider.activeKonsultasi;

    String selectedMethod = konsultasi?.metodePenanganan ?? 'gmeet';
    final dateController = TextEditingController(text: konsultasi?.jadwalPertemuan ?? '');
    final gmeetController = TextEditingController(text: konsultasi?.linkGmeet ?? '');
    final catatanController = TextEditingController(text: konsultasi?.catatanStaff ?? '');

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(24))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setModalState) => Padding(
          padding: EdgeInsets.only(
            bottom: MediaQuery.of(ctx).viewInsets.bottom,
            top: 24,
            left: 20,
            right: 20,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Atur Jadwal Penanganan',
                  style: GoogleFonts.outfit(fontSize: 18, fontWeight: FontWeight.bold, color: AppTheme.textDark),
                ),
                const SizedBox(height: 16),
                DropdownButtonFormField<String>(
                  value: selectedMethod,
                  decoration: InputDecoration(
                    labelText: 'Metode Penanganan',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                  ),
                  items: const [
                    DropdownMenuItem(value: 'gmeet', child: Text('Google Meet Online')),
                    DropdownMenuItem(value: 'tatap_muka', child: Text('Tatap Muka di Kantor')),
                    DropdownMenuItem(value: 'chat_only', child: Text('Chat Saja')),
                  ],
                  onChanged: (val) => setModalState(() => selectedMethod = val!),
                ),
                if (selectedMethod != 'chat_only') ...[
                  const SizedBox(height: 14),
                  TextField(
                    controller: dateController,
                    decoration: InputDecoration(
                      labelText: 'Tanggal & Jam (YYYY-MM-DD HH:MM)',
                      hintText: '2026-08-05 09:00',
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                    ),
                  ),
                ],
                if (selectedMethod == 'gmeet') ...[
                  const SizedBox(height: 14),
                  TextField(
                    controller: gmeetController,
                    decoration: InputDecoration(
                      labelText: 'Link Google Meet',
                      hintText: 'https://meet.google.com/xyz-...',
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                    ),
                  ),
                ],
                const SizedBox(height: 14),
                TextField(
                  controller: catatanController,
                  maxLines: 2,
                  decoration: InputDecoration(
                    labelText: 'Catatan Tambahan Staf',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                  ),
                ),
                const SizedBox(height: 24),
                SizedBox(
                  width: double.infinity,
                  height: 50,
                  child: ElevatedButton(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppTheme.primaryRoyalBlue,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                    ),
                    onPressed: () async {
                      Navigator.pop(ctx);
                      final success = await provider.setSchedule(
                        id: widget.konsultasiId,
                        metodePenanganan: selectedMethod,
                        jadwalPertemuan: dateController.text,
                        linkGmeet: gmeetController.text,
                        catatanStaff: catatanController.text,
                      );
                      if (success) {
                        Future.delayed(const Duration(milliseconds: 300), () => _scrollToBottom());
                      }
                    },
                    child: Text('Simpan Jadwal Penanganan', style: GoogleFonts.outfit(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 15)),
                  ),
                ),
                const SizedBox(height: 24),
              ],
            ),
          ),
        ),
      ),
    );
  }

  void _showCloseConfirm() {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
        title: Text('Tutup Tiket Konsultasi?', style: GoogleFonts.outfit(fontWeight: FontWeight.bold)),
        content: const Text('Konsultasi akan ditandai Selesai (Closed) dan ASN dipersilakan mengisi survei kepuasan SKM.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal', style: TextStyle(color: AppTheme.textMuted))),
          ElevatedButton(
            style: ElevatedButton.styleFrom(
              backgroundColor: AppTheme.statusGreenText,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            ),
            onPressed: () async {
              Navigator.pop(ctx);
              final provider = Provider.of<KonsultasiProvider>(context, listen: false);
              final success = await provider.closeKonsultasi(widget.konsultasiId);
              if (success) {
                Future.delayed(const Duration(milliseconds: 300), () => _scrollToBottom());
              }
            },
            child: const Text('Ya, Tutup Selesai', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
          ),
        ],
      ),
    );
  }

  void _showTransferDialog() async {
    try {
      final staffs = await ApiService.getStaffList();
      if (!mounted) return;
      if (staffs.isEmpty) {
        GlassNotification.show(context, message: 'Tidak ada staf lain yang tersedia untuk pengalihan.', type: GlassType.warning);
        return;
      }

      int? selectedStaffId;
      bool isProcessing = false;

      showDialog(
        context: context,
        barrierDismissible: false,
        builder: (ctx) => StatefulBuilder(
          builder: (context, setModalState) => AlertDialog(
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
            title: Text('🔄 Alihkan Penanganan', style: GoogleFonts.outfit(fontWeight: FontWeight.bold, fontSize: 18)),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Pilih Staf BKPSDM penerima pengalihan permohonan ini:', style: GoogleFonts.plusJakartaSans(fontSize: 12, color: AppTheme.textMuted)),
                const SizedBox(height: 12),
                DropdownButtonFormField<int>(
                  value: selectedStaffId,
                  isExpanded: true,
                  decoration: InputDecoration(
                    contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                  hint: Text('-- Pilih Staf --', style: GoogleFonts.plusJakartaSans(fontSize: 12)),
                  items: staffs.map((s) => DropdownMenuItem<int>(
                    value: s['id'],
                    child: Text(
                      '${s['name']} ${s['bidang'] != null ? "(${s['bidang']['nama_bidang']})" : ""}',
                      overflow: TextOverflow.ellipsis,
                      style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.w600),
                    ),
                  )).toList(),
                  onChanged: isProcessing ? null : (val) => setModalState(() => selectedStaffId = val),
                ),
              ],
            ),
            actions: [
              if (!isProcessing)
                TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal', style: TextStyle(color: AppTheme.textMuted))),
              ElevatedButton(
                style: ElevatedButton.styleFrom(backgroundColor: AppTheme.primaryRoyalBlue, shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12))),
                onPressed: (selectedStaffId == null || isProcessing) ? null : () async {
                  final targetId = selectedStaffId!;
                  setModalState(() => isProcessing = true);
                  try {
                    final res = await ApiService.transferKonsultasi(id: widget.konsultasiId, targetStaffId: targetId);
                    if (ctx.mounted) Navigator.pop(ctx); // Tutup dialog modal
                    
                    if (mounted) {
                      if (res['success'] == true) {
                        Navigator.of(context).pop({
                          'transferred': true,
                          'message': res['message'] ?? 'Penanganan konsultasi berhasil dialihkan.',
                        });
                      } else {
                        GlassNotification.show(context, message: res['message'] ?? 'Gagal mengalihkan konsultasi', type: GlassType.error);
                      }
                    }
                  } catch (e) {
                    if (ctx.mounted) Navigator.pop(ctx);
                    if (mounted) GlassNotification.show(context, message: 'Gagal mengalihkan: $e', type: GlassType.error);
                  }
                },
                child: isProcessing
                    ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                    : const Text('Proses Alihkan', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
              ),
            ],
          ),
        ),
      );
    } catch (e) {
      GlassNotification.show(context, message: 'Gagal mengambil daftar staf: $e', type: GlassType.error);
    }
  }

  @override
  Widget build(BuildContext context) {
    final provider = Provider.of<KonsultasiProvider>(context);
    final konsultasi = provider.activeKonsultasi;
    final messages = provider.activeMessages;

    if (messages.isNotEmpty) {
      if (_isFirstLoad) {
        _isFirstLoad = false;
        _lastMessageCount = messages.length;
        WidgetsBinding.instance.addPostFrameCallback((_) {
          _scrollToBottom(immediate: true);
          Future.delayed(const Duration(milliseconds: 100), () => _scrollToBottom(immediate: true));
          Future.delayed(const Duration(milliseconds: 300), () => _scrollToBottom());
        });
      } else if (messages.length != _lastMessageCount) {
        _lastMessageCount = messages.length;
        if (_isNearBottom()) {
          WidgetsBinding.instance.addPostFrameCallback((_) {
            _scrollToBottom();
          });
        }
      }
    }

    return Scaffold(
      backgroundColor: const Color(0xFFF1F5F9),
      appBar: AppBar(
        backgroundColor: AppTheme.primaryRoyalBlue,
        elevation: 0,
        title: Row(
          children: [
            CircleAvatar(
              backgroundColor: Colors.white,
              radius: 18,
              child: Text(
                konsultasi?.namaPemohon.substring(0, 1).toUpperCase() ?? 'A',
                style: GoogleFonts.outfit(color: AppTheme.primaryRoyalBlue, fontWeight: FontWeight.bold, fontSize: 14),
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    konsultasi?.namaPemohon ?? 'Permohonan ASN',
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: GoogleFonts.outfit(fontSize: 14, fontWeight: FontWeight.bold, color: Colors.white),
                  ),
                  Text(
                    'Tiket: ${konsultasi?.kodeTiket ?? '-'}',
                    style: GoogleFonts.plusJakartaSans(fontSize: 11, color: const Color(0xFFBFDBFE)),
                  ),
                ],
              ),
            ),
          ],
        ),
        actions: [
          Builder(
            builder: (ctx) {
              final authProvider = Provider.of<AuthProvider>(context, listen: false);
              final isClosed = konsultasi?.status == 'closed';
              final isAssignedToMe = konsultasi != null &&
                  (konsultasi.staffId == null ||
                      konsultasi.staffId == authProvider.user?.id ||
                      (authProvider.user?.isSuperAdmin ?? false));

              if (!isAssignedToMe || isClosed) {
                return const SizedBox.shrink();
              }

              return IconButton(
                icon: const Icon(Icons.swap_horiz_rounded, color: Colors.white),
                tooltip: 'Alihkan Penanganan Staf',
                onPressed: _showTransferDialog,
              );
            },
          ),
          IconButton(
            icon: const Icon(Icons.info_outline_rounded, color: Colors.white),
            tooltip: 'Detail Tiket',
            onPressed: () => setState(() => _showTicketDetail = !_showTicketDetail),
          ),
        ],
      ),
      body: Column(
        children: [
          // Detail Ticket Card Overlay
          if (_showTicketDetail && konsultasi != null)
            AnimatedContainer(
              duration: const Duration(milliseconds: 250),
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                boxShadow: AppTheme.softShadow,
                border: const Border(bottom: BorderSide(color: Color(0xFFE2E8F0))),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                        child: Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                          decoration: BoxDecoration(color: AppTheme.softBlueTint, borderRadius: BorderRadius.circular(8)),
                          child: Text(
                            'Kategori: ${konsultasi.kategoriName ?? "Umum"}',
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                            style: GoogleFonts.plusJakartaSans(fontWeight: FontWeight.bold, color: AppTheme.primaryRoyalBlue, fontSize: 11),
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                        decoration: BoxDecoration(
                          color: konsultasi.status == 'closed'
                              ? Colors.grey.shade100
                              : AppTheme.statusGreenBg,
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(
                          konsultasi.statusLabel,
                          style: GoogleFonts.plusJakartaSans(
                            fontSize: 11,
                            fontWeight: FontWeight.bold,
                            color: konsultasi.status == 'closed'
                                ? Colors.grey.shade700
                                : AppTheme.statusGreenText,
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Text(konsultasi.judul, style: GoogleFonts.outfit(fontWeight: FontWeight.bold, fontSize: 15, color: AppTheme.textDark)),
                  const SizedBox(height: 4),
                  Text(konsultasi.deskripsi, style: GoogleFonts.plusJakartaSans(fontSize: 12, color: AppTheme.textMuted)),
                  Builder(
                    builder: (ctx) {
                      final authProvider = Provider.of<AuthProvider>(context, listen: false);
                      final isClosed = konsultasi.status == 'closed';
                      final isAssignedToMe = konsultasi.staffId == null ||
                          konsultasi.staffId == authProvider.user?.id ||
                          (authProvider.user?.isSuperAdmin ?? false);

                      if (!isAssignedToMe || isClosed) {
                        return const SizedBox.shrink();
                      }

                      return Column(
                        children: [
                          const SizedBox(height: 12),
                          Wrap(
                            spacing: 10,
                            runSpacing: 8,
                            children: [
                              ElevatedButton.icon(
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: AppTheme.primaryRoyalBlue,
                                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                                ),
                                icon: const Icon(Icons.calendar_today_rounded, size: 14, color: Colors.white),
                                label: Text('Atur Jadwal', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: Colors.white, fontWeight: FontWeight.bold)),
                                onPressed: _showScheduleModal,
                              ),
                              ElevatedButton.icon(
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: AppTheme.statusGreenText,
                                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                                ),
                                icon: const Icon(Icons.check_circle_rounded, size: 14, color: Colors.white),
                                label: Text('Tutup Tiket', style: GoogleFonts.plusJakartaSans(fontSize: 11, color: Colors.white, fontWeight: FontWeight.bold)),
                                onPressed: _showCloseConfirm,
                              ),
                            ],
                          ),
                        ],
                      );
                    },
                  ),
                ],
              ),
            ),

          // Messages List
          Expanded(
            child: (konsultasi == null || konsultasi.id != widget.konsultasiId)
                ? const Center(
                    child: CircularProgressIndicator(color: AppTheme.primaryRoyalBlue),
                  )
                : ListView.builder(
                    controller: _scrollController,
                    padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
                    itemCount: messages.length,
                    itemBuilder: (ctx, idx) {
                      final msg = messages[idx];
                      final showDateBadge = _shouldShowDateBadge(messages, idx);
                      final dateLabel = _getDateLabel(msg.createdAt);

                      return Column(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          if (showDateBadge) _buildDateBadge(dateLabel),
                          _buildMessageBubble(msg),
                        ],
                      );
                    },
                  ),
          ),
          Builder(
            builder: (ctx) {
              final authProvider = Provider.of<AuthProvider>(context, listen: false);
              final isClosed = konsultasi?.status == 'closed';
              final isAssignedToMe = konsultasi != null &&
                  (konsultasi.staffId == null ||
                      konsultasi.staffId == authProvider.user?.id ||
                      (authProvider.user?.isSuperAdmin ?? false));

              if (!isClosed && isAssignedToMe) {
                return Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                  decoration: const BoxDecoration(
                    color: Colors.white,
                    boxShadow: [
                      BoxShadow(color: Colors.black12, blurRadius: 10, offset: Offset(0, -2)),
                    ],
                  ),
                  child: SafeArea(
                    child: Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        if (_selectedFiles.isNotEmpty)
                          Container(
                            margin: const EdgeInsets.only(bottom: 8),
                            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                            decoration: BoxDecoration(
                              color: AppTheme.softBlueTint,
                              borderRadius: BorderRadius.circular(16),
                              border: Border.all(color: AppTheme.borderBlue),
                            ),
                            child: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                const Icon(Icons.image_rounded, size: 16, color: AppTheme.primaryRoyalBlue),
                                const SizedBox(width: 6),
                                Text(
                                  '${_selectedFiles.length} foto dipilih',
                                  style: GoogleFonts.plusJakartaSans(fontSize: 12, fontWeight: FontWeight.bold, color: AppTheme.primaryRoyalBlue),
                                ),
                                const SizedBox(width: 8),
                                InkWell(
                                  onTap: () => setState(() => _selectedFiles.clear()),
                                  child: const Icon(Icons.cancel, size: 16, color: Colors.redAccent),
                                ),
                              ],
                            ),
                          ),
                        Row(
                          children: [
                            IconButton(
                              icon: const Icon(Icons.attach_file_rounded, color: AppTheme.primaryRoyalBlue),
                              onPressed: _pickImages,
                            ),
                            Expanded(
                              child: TextField(
                                controller: _messageController,
                                style: GoogleFonts.plusJakartaSans(fontSize: 13, fontWeight: FontWeight.w600),
                                decoration: InputDecoration(
                                  hintText: 'Ketik balasan pesan untuk ASN...',
                                  hintStyle: GoogleFonts.plusJakartaSans(color: AppTheme.textLight, fontSize: 13),
                                  filled: true,
                                  fillColor: AppTheme.scaffoldBg,
                                  contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                                  border: OutlineInputBorder(
                                    borderRadius: BorderRadius.circular(24),
                                    borderSide: BorderSide.none,
                                  ),
                                ),
                              ),
                            ),
                            const SizedBox(width: 8),
                            Container(
                              decoration: const BoxDecoration(
                                color: AppTheme.primaryRoyalBlue,
                                shape: BoxShape.circle,
                              ),
                              child: IconButton(
                                icon: provider.isSendingMessage
                                    ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                                    : const Icon(Icons.send_rounded, color: Colors.white, size: 18),
                                onPressed: provider.isSendingMessage ? null : _handleSend,
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                );
              } else {
                final isTransferredAway = !isAssignedToMe;
                return Container(
                  padding: const EdgeInsets.all(14),
                  width: double.infinity,
                  color: isTransferredAway ? const Color(0xFFFFF7ED) : const Color(0xFFF1F5F9),
                  child: SafeArea(
                    child: Text(
                      isTransferredAway
                          ? '🔄 Penanganan permohonan ini telah dialihkan ke ${konsultasi?.staffName ?? "Staf Lain"}. Chat bersifat read-only bagi Anda.'
                          : 'Konsultasi ini telah ditutup & diselesaikan. Chat bersifat read-only.',
                      textAlign: TextAlign.center,
                      style: GoogleFonts.plusJakartaSans(
                        fontSize: 12,
                        fontWeight: FontWeight.bold,
                        color: isTransferredAway ? const Color(0xFFC2410C) : AppTheme.textMuted,
                      ),
                    ),
                  ),
                );
              }
            },
          ),
        ],
      ),
    );
  }

  String _getDateLabel(String rawDate) {
    if (rawDate.trim().isEmpty) return 'Hari ini';
    try {
      final DateTime parsed = DateTime.parse(rawDate).toLocal();
      final DateTime now = DateTime.now();
      final DateTime today = DateTime(now.year, now.month, now.day);
      final DateTime yesterday = today.subtract(const Duration(days: 1));
      final DateTime msgDate = DateTime(parsed.year, parsed.month, parsed.day);

      if (msgDate == today) {
        return 'Hari ini';
      } else if (msgDate == yesterday) {
        return 'Kemarin';
      } else {
        const List<String> months = [
          '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
          'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        return '${parsed.day} ${months[parsed.month]} ${parsed.year}';
      }
    } catch (_) {
      return rawDate.contains('T') ? rawDate.split('T')[0] : rawDate;
    }
  }

  bool _shouldShowDateBadge(List<MessageModel> messages, int index) {
    if (index == 0) return true;
    final currentLabel = _getDateLabel(messages[index].createdAt);
    final previousLabel = _getDateLabel(messages[index - 1].createdAt);
    return currentLabel != previousLabel;
  }

  Widget _buildDateBadge(String label) {
    return Center(
      child: Container(
        margin: const EdgeInsets.only(top: 8, bottom: 14),
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 5),
        decoration: BoxDecoration(
          color: const Color(0xFF64748B).withOpacity(0.85),
          borderRadius: BorderRadius.circular(16),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.08),
              blurRadius: 4,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Text(
          label,
          style: GoogleFonts.plusJakartaSans(
            fontSize: 11,
            fontWeight: FontWeight.w700,
            color: Colors.white,
            letterSpacing: 0.2,
          ),
        ),
      ),
    );
  }

  Widget _buildMessageBubble(MessageModel msg) {
    final isStaff = msg.isStaff;
    return Align(
      alignment: isStaff ? Alignment.centerRight : Alignment.centerLeft,
      child: Container(
        margin: const EdgeInsets.only(bottom: 12),
        constraints: BoxConstraints(maxWidth: MediaQuery.of(context).size.width * 0.78),
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
        decoration: BoxDecoration(
          color: isStaff ? AppTheme.primaryRoyalBlue : Colors.white,
          borderRadius: BorderRadius.only(
            topLeft: const Radius.circular(18),
            topRight: const Radius.circular(18),
            bottomLeft: Radius.circular(isStaff ? 18 : 4),
            bottomRight: Radius.circular(isStaff ? 4 : 18),
          ),
          boxShadow: AppTheme.softShadow,
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              isStaff ? (msg.senderName ?? 'Staf BKPSDM') : 'ASN Pemohon',
              style: GoogleFonts.plusJakartaSans(
                fontSize: 10,
                fontWeight: FontWeight.w800,
                color: isStaff ? const Color(0xFFBFDBFE) : AppTheme.primaryRoyalBlue,
              ),
            ),
            const SizedBox(height: 4),
            if (msg.message.isNotEmpty)
              Text(
                msg.message,
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 13,
                  fontWeight: FontWeight.w500,
                  color: isStaff ? Colors.white : AppTheme.textDark,
                ),
              ),
            if (msg.attachmentPath != null) ...[
              const SizedBox(height: 8),
              if (msg.isImage)
                GestureDetector(
                  onTap: () {
                    FullScreenImageViewer.show(
                      context,
                      imageUrl: msg.fullAttachmentUrl,
                      cacheKey: msg.attachmentPath,
                      title: msg.senderName ?? (isStaff ? 'Anda' : 'ASN Pemohon'),
                      subtitle: msg.createdAt,
                    );
                  },
                  child: ClipRRect(
                    borderRadius: BorderRadius.circular(14),
                    child: Image.network(
                      msg.fullAttachmentUrl,
                      fit: BoxFit.cover,
                      errorBuilder: (_, __, ___) => const Icon(Icons.broken_image, color: Colors.grey),
                    ),
                  ),
                )
              else
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: isStaff ? Colors.white.withOpacity(0.15) : const Color(0xFFF1F5F9),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(Icons.insert_drive_file_rounded, size: 18, color: isStaff ? Colors.white : AppTheme.primaryRoyalBlue),
                      const SizedBox(width: 6),
                      Text('Lampiran Dokumen', style: GoogleFonts.plusJakartaSans(fontSize: 11, fontWeight: FontWeight.bold, color: isStaff ? Colors.white : AppTheme.textDark)),
                    ],
                  ),
                ),
            ],
            const SizedBox(height: 4),
            Row(
              mainAxisSize: MainAxisSize.min,
              mainAxisAlignment: MainAxisAlignment.end,
              children: [
                Text(
                  msg.createdAt.contains('T') ? msg.createdAt.split('T')[1].substring(0, 5) : '',
                  style: GoogleFonts.plusJakartaSans(
                    fontSize: 9,
                    color: isStaff ? const Color(0xFF93C5FD) : AppTheme.textLight,
                  ),
                ),
                if (isStaff) ...[
                  const SizedBox(width: 4),
                  const Icon(Icons.done_all_rounded, size: 12, color: Colors.white),
                ],
              ],
            ),
          ],
        ),
      ),
    );
  }
}
