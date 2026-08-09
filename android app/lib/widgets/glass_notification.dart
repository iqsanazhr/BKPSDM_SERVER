import 'dart:ui';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../services/notification_service.dart';

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// Glassmorphism iOS 26 — Toast Notification
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

enum GlassType { success, error, warning, info }

class GlassNotification {
  static OverlayEntry? _currentEntry;

  static void show(
    BuildContext context, {
    required String message,
    GlassType type = GlassType.success,
    Duration duration = const Duration(milliseconds: 3500),
    bool showSystemNotification = true,
  }) {
    _currentEntry?.remove();
    _currentEntry = null;

    // Otomatis kirim Notifikasi Sistem Android ke Status Bar / Notification Drawer
    if (showSystemNotification) {
      String title = 'BKPSDM Banjarnegara';
      switch (type) {
        case GlassType.success:
          title = '✅ Berhasil';
          break;
        case GlassType.error:
          title = '❌ Perhatian / Gagal';
          break;
        case GlassType.warning:
          title = '⚠️ Peringatan';
          break;
        case GlassType.info:
          title = 'ℹ️ Informasi BKPSDM';
          break;
      }
      NotificationService.showNotification(
        title: title,
        body: message,
      );
    }

    final overlay = Overlay.of(context);
    late OverlayEntry entry;

    entry = OverlayEntry(
      builder: (ctx) => _GlassToastWidget(
        message: message,
        type: type,
        duration: duration,
        onDismiss: () {
          entry.remove();
          if (_currentEntry == entry) _currentEntry = null;
        },
      ),
    );

    _currentEntry = entry;
    overlay.insert(entry);
  }
}

class _GlassToastWidget extends StatefulWidget {
  final String message;
  final GlassType type;
  final Duration duration;
  final VoidCallback onDismiss;

  const _GlassToastWidget({
    required this.message,
    required this.type,
    required this.duration,
    required this.onDismiss,
  });

  @override
  State<_GlassToastWidget> createState() => _GlassToastWidgetState();
}

class _GlassToastWidgetState extends State<_GlassToastWidget>
    with SingleTickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<Offset> _slideAnim;
  late Animation<double> _fadeAnim;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 500),
    );

    _slideAnim = Tween<Offset>(
      begin: const Offset(0, -1.2),
      end: Offset.zero,
    ).animate(CurvedAnimation(parent: _controller, curve: Curves.easeOutBack));

    _fadeAnim = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _controller, curve: Curves.easeOut),
    );

    _controller.forward();

    Future.delayed(widget.duration, () {
      if (mounted) _dismiss();
    });
  }

  void _dismiss() async {
    if (!mounted) return;
    await _controller.reverse();
    widget.onDismiss();
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final config = _typeConfig(widget.type);
    final topPadding = MediaQuery.of(context).padding.top;

    return Positioned(
      top: topPadding + 12,
      left: 16,
      right: 16,
      child: Material(
        type: MaterialType.transparency,
        child: SlideTransition(
          position: _slideAnim,
          child: FadeTransition(
            opacity: _fadeAnim,
            child: GestureDetector(
              onTap: _dismiss,
              onVerticalDragUpdate: (details) {
                if (details.primaryDelta != null && details.primaryDelta! < -5) {
                  _dismiss();
                }
              },
              child: ClipRRect(
                borderRadius: BorderRadius.circular(22),
                child: BackdropFilter(
                  filter: ImageFilter.blur(sigmaX: 24, sigmaY: 24),
                  child: Container(
                    padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 14),
                    decoration: BoxDecoration(
                      color: config['glassColor'] as Color,
                      borderRadius: BorderRadius.circular(22),
                      border: Border.all(
                        color: (config['borderColor'] as Color),
                        width: 1,
                      ),
                      boxShadow: [
                        BoxShadow(
                          color: (config['shadowColor'] as Color),
                          blurRadius: 30,
                          offset: const Offset(0, 10),
                        ),
                        BoxShadow(
                          color: Colors.black.withOpacity(0.06),
                          blurRadius: 10,
                          offset: const Offset(0, 2),
                        ),
                      ],
                    ),
                    child: Row(
                      children: [
                        // Icon
                        Container(
                          width: 38,
                          height: 38,
                          decoration: BoxDecoration(
                            color: (config['iconBg'] as Color),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: Icon(
                            config['icon'] as IconData,
                            color: config['iconColor'] as Color,
                            size: 20,
                          ),
                        ),
                        const SizedBox(width: 12),
                        // Message
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Text(
                                config['title'] as String,
                                style: GoogleFonts.outfit(
                                  fontSize: 13,
                                  fontWeight: FontWeight.w800,
                                  color: config['titleColor'] as Color,
                                  decoration: TextDecoration.none,
                                ),
                              ),
                              const SizedBox(height: 2),
                              Text(
                                widget.message,
                                style: GoogleFonts.plusJakartaSans(
                                  fontSize: 12,
                                  fontWeight: FontWeight.w500,
                                  color: config['msgColor'] as Color,
                                  height: 1.3,
                                  decoration: TextDecoration.none,
                                ),
                                maxLines: 3,
                                overflow: TextOverflow.ellipsis,
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(width: 8),
                        // Dismiss
                        Icon(Icons.close_rounded, size: 18, color: (config['msgColor'] as Color).withOpacity(0.5)),
                      ],
                    ),
                  ),
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }

  Map<String, dynamic> _typeConfig(GlassType type) {
    switch (type) {
      case GlassType.success:
        return {
          'glassColor': const Color(0xFFE8FFF0).withOpacity(0.78),
          'borderColor': const Color(0xFF6EE7B7).withOpacity(0.5),
          'shadowColor': const Color(0xFF059669).withOpacity(0.12),
          'iconBg': const Color(0xFFD1FAE5),
          'icon': Icons.check_circle_rounded,
          'iconColor': const Color(0xFF059669),
          'title': 'Berhasil',
          'titleColor': const Color(0xFF065F46),
          'msgColor': const Color(0xFF047857),
        };
      case GlassType.error:
        return {
          'glassColor': const Color(0xFFFFF0F0).withOpacity(0.78),
          'borderColor': const Color(0xFFFCA5A5).withOpacity(0.5),
          'shadowColor': const Color(0xFFDC2626).withOpacity(0.12),
          'iconBg': const Color(0xFFFEE2E2),
          'icon': Icons.error_rounded,
          'iconColor': const Color(0xFFDC2626),
          'title': 'Gagal',
          'titleColor': const Color(0xFF991B1B),
          'msgColor': const Color(0xFFB91C1C),
        };
      case GlassType.warning:
        return {
          'glassColor': const Color(0xFFFFF8EB).withOpacity(0.78),
          'borderColor': const Color(0xFFFCD34D).withOpacity(0.5),
          'shadowColor': const Color(0xFFD97706).withOpacity(0.12),
          'iconBg': const Color(0xFFFEF3C7),
          'icon': Icons.warning_rounded,
          'iconColor': const Color(0xFFD97706),
          'title': 'Peringatan',
          'titleColor': const Color(0xFF92400E),
          'msgColor': const Color(0xFFB45309),
        };
      case GlassType.info:
        return {
          'glassColor': const Color(0xFFEFF6FF).withOpacity(0.78),
          'borderColor': const Color(0xFFBFDBFE).withOpacity(0.5),
          'shadowColor': const Color(0xFF2563EB).withOpacity(0.12),
          'iconBg': const Color(0xFFDBEAFE),
          'icon': Icons.info_rounded,
          'iconColor': const Color(0xFF2563EB),
          'title': 'Informasi',
          'titleColor': const Color(0xFF1E40AF),
          'msgColor': const Color(0xFF1D4ED8),
        };
    }
  }
}

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// Glassmorphism iOS 26 — Confirmation Dialog
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

class GlassDialog {
  static Future<bool?> showConfirm(
    BuildContext context, {
    required String title,
    required String message,
    String confirmText = 'Lanjutkan',
    String cancelText = 'Batal',
    GlassType type = GlassType.info,
    IconData? icon,
  }) async {
    return showGeneralDialog<bool>(
      context: context,
      barrierDismissible: true,
      barrierLabel: 'GlassDialog',
      barrierColor: Colors.black.withOpacity(0.35),
      transitionDuration: const Duration(milliseconds: 350),
      transitionBuilder: (ctx, a1, a2, child) {
        return BackdropFilter(
          filter: ImageFilter.blur(
            sigmaX: 12 * a1.value,
            sigmaY: 12 * a1.value,
          ),
          child: FadeTransition(
            opacity: a1,
            child: ScaleTransition(
              scale: Tween<double>(begin: 0.85, end: 1.0).animate(
                CurvedAnimation(parent: a1, curve: Curves.easeOutBack),
              ),
              child: child,
            ),
          ),
        );
      },
      pageBuilder: (ctx, a1, a2) {
        return _GlassDialogContent(
          title: title,
          message: message,
          confirmText: confirmText,
          cancelText: cancelText,
          type: type,
          icon: icon,
        );
      },
    );
  }

  /// Input dialog (untuk IP Server, dll)
  static Future<String?> showInput(
    BuildContext context, {
    required String title,
    String? subtitle,
    required String hintText,
    String initialValue = '',
    String confirmText = 'Simpan',
    String cancelText = 'Batal',
    IconData icon = Icons.edit_rounded,
    Widget? prefixIcon,
  }) async {
    return showGeneralDialog<String>(
      context: context,
      barrierDismissible: true,
      barrierLabel: 'GlassInputDialog',
      barrierColor: Colors.black.withOpacity(0.35),
      transitionDuration: const Duration(milliseconds: 350),
      transitionBuilder: (ctx, a1, a2, child) {
        return BackdropFilter(
          filter: ImageFilter.blur(sigmaX: 12 * a1.value, sigmaY: 12 * a1.value),
          child: FadeTransition(
            opacity: a1,
            child: ScaleTransition(
              scale: Tween<double>(begin: 0.85, end: 1.0).animate(
                CurvedAnimation(parent: a1, curve: Curves.easeOutBack),
              ),
              child: child,
            ),
          ),
        );
      },
      pageBuilder: (ctx, a1, a2) {
        return _GlassInputDialogContent(
          title: title,
          subtitle: subtitle,
          hintText: hintText,
          initialValue: initialValue,
          confirmText: confirmText,
          cancelText: cancelText,
          icon: icon,
          prefixIcon: prefixIcon,
        );
      },
    );
  }
}

class _GlassDialogContent extends StatelessWidget {
  final String title;
  final String message;
  final String confirmText;
  final String cancelText;
  final GlassType type;
  final IconData? icon;

  const _GlassDialogContent({
    required this.title,
    required this.message,
    required this.confirmText,
    required this.cancelText,
    required this.type,
    this.icon,
  });

  @override
  Widget build(BuildContext context) {
    final config = _typeColors(type);

    return Center(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 32),
        child: ClipRRect(
          borderRadius: BorderRadius.circular(28),
          child: BackdropFilter(
            filter: ImageFilter.blur(sigmaX: 28, sigmaY: 28),
            child: Container(
              width: double.infinity,
              constraints: const BoxConstraints(maxWidth: 380),
              decoration: BoxDecoration(
                color: Colors.white.withOpacity(0.82),
                borderRadius: BorderRadius.circular(28),
                border: Border.all(
                  color: Colors.white.withOpacity(0.5),
                  width: 1.5,
                ),
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.08),
                    blurRadius: 40,
                    offset: const Offset(0, 16),
                  ),
                  BoxShadow(
                    color: (config['shadow'] as Color).withOpacity(0.1),
                    blurRadius: 24,
                    offset: const Offset(0, 8),
                  ),
                ],
              ),
              child: Material(
                color: Colors.transparent,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const SizedBox(height: 28),
                    // Icon
                    Container(
                      width: 60,
                      height: 60,
                      decoration: BoxDecoration(
                        color: config['iconBg'] as Color,
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: Icon(
                        icon ?? config['icon'] as IconData,
                        color: config['iconColor'] as Color,
                        size: 30,
                      ),
                    ),
                    const SizedBox(height: 18),
                    // Title
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 24),
                      child: Text(
                        title,
                        textAlign: TextAlign.center,
                        style: GoogleFonts.outfit(
                          fontSize: 18,
                          fontWeight: FontWeight.w800,
                          color: const Color(0xFF0F172A),
                        ),
                      ),
                    ),
                    const SizedBox(height: 8),
                    // Message
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 24),
                      child: Text(
                        message,
                        textAlign: TextAlign.center,
                        style: GoogleFonts.plusJakartaSans(
                          fontSize: 13,
                          fontWeight: FontWeight.w500,
                          color: const Color(0xFF64748B),
                          height: 1.5,
                        ),
                      ),
                    ),
                    const SizedBox(height: 24),
                    // Divider
                    Container(
                      height: 1,
                      color: Colors.grey.withOpacity(0.12),
                    ),
                    // Buttons
                    Row(
                      children: [
                        // Cancel
                        Expanded(
                          child: InkWell(
                            onTap: () => Navigator.of(context).pop(false),
                            borderRadius: const BorderRadius.only(
                              bottomLeft: Radius.circular(28),
                            ),
                            child: Container(
                              padding: const EdgeInsets.symmetric(vertical: 16),
                              decoration: BoxDecoration(
                                border: Border(
                                  right: BorderSide(
                                    color: Colors.grey.withOpacity(0.12),
                                    width: 1,
                                  ),
                                ),
                              ),
                              child: Text(
                                cancelText,
                                textAlign: TextAlign.center,
                                style: GoogleFonts.plusJakartaSans(
                                  fontSize: 15,
                                  fontWeight: FontWeight.w700,
                                  color: const Color(0xFF64748B),
                                ),
                              ),
                            ),
                          ),
                        ),
                        // Confirm
                        Expanded(
                          child: InkWell(
                            onTap: () => Navigator.of(context).pop(true),
                            borderRadius: const BorderRadius.only(
                              bottomRight: Radius.circular(28),
                            ),
                            child: Container(
                              padding: const EdgeInsets.symmetric(vertical: 16),
                              child: Text(
                                confirmText,
                                textAlign: TextAlign.center,
                                style: GoogleFonts.plusJakartaSans(
                                  fontSize: 15,
                                  fontWeight: FontWeight.w800,
                                  color: config['iconColor'] as Color,
                                ),
                              ),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }

  Map<String, dynamic> _typeColors(GlassType type) {
    switch (type) {
      case GlassType.success:
        return {
          'iconBg': const Color(0xFFD1FAE5),
          'icon': Icons.check_circle_rounded,
          'iconColor': const Color(0xFF059669),
          'shadow': const Color(0xFF059669),
        };
      case GlassType.error:
        return {
          'iconBg': const Color(0xFFFEE2E2),
          'icon': Icons.error_rounded,
          'iconColor': const Color(0xFFDC2626),
          'shadow': const Color(0xFFDC2626),
        };
      case GlassType.warning:
        return {
          'iconBg': const Color(0xFFFEF3C7),
          'icon': Icons.warning_rounded,
          'iconColor': const Color(0xFFD97706),
          'shadow': const Color(0xFFD97706),
        };
      case GlassType.info:
        return {
          'iconBg': const Color(0xFFDBEAFE),
          'icon': Icons.info_rounded,
          'iconColor': const Color(0xFF2563EB),
          'shadow': const Color(0xFF2563EB),
        };
    }
  }
}

class _GlassInputDialogContent extends StatefulWidget {
  final String title;
  final String? subtitle;
  final String hintText;
  final String initialValue;
  final String confirmText;
  final String cancelText;
  final IconData icon;
  final Widget? prefixIcon;

  const _GlassInputDialogContent({
    required this.title,
    this.subtitle,
    required this.hintText,
    required this.initialValue,
    required this.confirmText,
    required this.cancelText,
    required this.icon,
    this.prefixIcon,
  });

  @override
  State<_GlassInputDialogContent> createState() => _GlassInputDialogContentState();
}

class _GlassInputDialogContentState extends State<_GlassInputDialogContent> {
  late TextEditingController _controller;

  @override
  void initState() {
    super.initState();
    _controller = TextEditingController(text: widget.initialValue);
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 32),
        child: ClipRRect(
          borderRadius: BorderRadius.circular(28),
          child: BackdropFilter(
            filter: ImageFilter.blur(sigmaX: 28, sigmaY: 28),
            child: Container(
              width: double.infinity,
              constraints: const BoxConstraints(maxWidth: 380),
              decoration: BoxDecoration(
                color: Colors.white.withOpacity(0.82),
                borderRadius: BorderRadius.circular(28),
                border: Border.all(color: Colors.white.withOpacity(0.5), width: 1.5),
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.08),
                    blurRadius: 40,
                    offset: const Offset(0, 16),
                  ),
                ],
              ),
              child: Material(
                color: Colors.transparent,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const SizedBox(height: 28),
                    // Icon
                    Container(
                      width: 60,
                      height: 60,
                      decoration: BoxDecoration(
                        color: const Color(0xFFDBEAFE),
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: Icon(widget.icon, color: const Color(0xFF2563EB), size: 30),
                    ),
                    const SizedBox(height: 18),
                    // Title
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 24),
                      child: Text(
                        widget.title,
                        textAlign: TextAlign.center,
                        style: GoogleFonts.outfit(fontSize: 18, fontWeight: FontWeight.w800, color: const Color(0xFF0F172A)),
                      ),
                    ),
                    if (widget.subtitle != null) ...[
                      const SizedBox(height: 6),
                      Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 24),
                        child: Text(
                          widget.subtitle!,
                          textAlign: TextAlign.center,
                          style: GoogleFonts.plusJakartaSans(fontSize: 12, color: const Color(0xFF64748B), height: 1.4),
                        ),
                      ),
                    ],
                    const SizedBox(height: 18),
                    // Text Field
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 24),
                      child: TextField(
                        controller: _controller,
                        style: GoogleFonts.plusJakartaSans(fontSize: 14, fontWeight: FontWeight.w600),
                        decoration: InputDecoration(
                          hintText: widget.hintText,
                          hintStyle: GoogleFonts.plusJakartaSans(color: const Color(0xFF94A3B8)),
                          prefixIcon: widget.prefixIcon ?? const Icon(Icons.dns_outlined, color: Color(0xFF2563EB)),
                          filled: true,
                          fillColor: const Color(0xFFF8FAFC),
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(16),
                            borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
                          ),
                          enabledBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(16),
                            borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
                          ),
                          focusedBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(16),
                            borderSide: const BorderSide(color: Color(0xFF2563EB), width: 2),
                          ),
                          contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                        ),
                      ),
                    ),
                    const SizedBox(height: 24),
                    // Divider
                    Container(height: 1, color: Colors.grey.withOpacity(0.12)),
                    // Buttons
                    Row(
                      children: [
                        Expanded(
                          child: InkWell(
                            onTap: () => Navigator.of(context).pop(null),
                            borderRadius: const BorderRadius.only(bottomLeft: Radius.circular(28)),
                            child: Container(
                              padding: const EdgeInsets.symmetric(vertical: 16),
                              decoration: BoxDecoration(
                                border: Border(right: BorderSide(color: Colors.grey.withOpacity(0.12), width: 1)),
                              ),
                              child: Text(
                                widget.cancelText,
                                textAlign: TextAlign.center,
                                style: GoogleFonts.plusJakartaSans(fontSize: 15, fontWeight: FontWeight.w700, color: const Color(0xFF64748B)),
                              ),
                            ),
                          ),
                        ),
                        Expanded(
                          child: InkWell(
                            onTap: () => Navigator.of(context).pop(_controller.text),
                            borderRadius: const BorderRadius.only(bottomRight: Radius.circular(28)),
                            child: Container(
                              padding: const EdgeInsets.symmetric(vertical: 16),
                              child: Text(
                                widget.confirmText,
                                textAlign: TextAlign.center,
                                style: GoogleFonts.plusJakartaSans(fontSize: 15, fontWeight: FontWeight.w800, color: const Color(0xFF2563EB)),
                              ),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}
