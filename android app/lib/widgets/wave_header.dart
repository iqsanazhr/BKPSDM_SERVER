import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

// -------------------------------------------------------------
// 1. WAVE HEADER WIDGET (3-Layer Web Wave - Used for Login Screen)
// -------------------------------------------------------------
class BottomWavePainter extends CustomPainter {
  @override
  void paint(Canvas canvas, Size size) {
    final double w = size.width;
    final double h = size.height;

    // 0. Base background (#F8FAFC)
    final Paint bgPaint = Paint()
      ..color = const Color(0xFFF8FAFC)
      ..style = PaintingStyle.fill;
    canvas.drawRect(Rect.fromLTWH(0, 0, w, h), bgPaint);

    // 1. Layer 1: Light Blue Wave (#93C5FD)
    final Paint paint1 = Paint()
      ..color = const Color(0xFF93C5FD)
      ..style = PaintingStyle.fill;

    final Path path1 = Path();
    path1.moveTo(0, 0);
    path1.cubicTo(
      w * (420 / 1440), h * (280 / 320),
      w * (720 / 1440), h * (20 / 320),
      w * (1100 / 1440), h * (280 / 320),
    );
    path1.cubicTo(
      w * (1280 / 1440), h * (340 / 320),
      w * (1380 / 1440), h * (260 / 320),
      w, h * (280 / 320),
    );
    path1.lineTo(w, 0);
    path1.lineTo(0, 0);
    path1.close();
    canvas.drawPath(path1, paint1);

    // 2. Layer 2: Medium Blue Wave (#4D74E6)
    final Paint paint2 = Paint()
      ..color = const Color(0xFF4D74E6)
      ..style = PaintingStyle.fill;

    final Path path2 = Path();
    path2.moveTo(0, 0);
    path2.cubicTo(
      w * (380 / 1440), h * (230 / 320),
      w * (680 / 1440), h * (-20 / 320),
      w * (1020 / 1440), h * (220 / 320),
    );
    path2.cubicTo(
      w * (1220 / 1440), h * (290 / 320),
      w * (1350 / 1440), h * (210 / 320),
      w, h * (230 / 320),
    );
    path2.lineTo(w, 0);
    path2.lineTo(0, 0);
    path2.close();
    canvas.drawPath(path2, paint2);

    // 3. Layer 3: Primary Royal Blue Wave (#2B4BAB)
    final Paint paint3 = Paint()
      ..color = AppTheme.primaryRoyalBlue
      ..style = PaintingStyle.fill;

    final Path path3 = Path();
    path3.moveTo(0, 0);
    path3.cubicTo(
      w * (340 / 1440), h * (170 / 320),
      w * (640 / 1440), h * (-60 / 320),
      w * (940 / 1440), h * (160 / 320),
    );
    path3.cubicTo(
      w * (1150 / 1440), h * (230 / 320),
      w * (1320 / 1440), h * (150 / 320),
      w, h * (170 / 320),
    );
    path3.lineTo(w, 0);
    path3.lineTo(0, 0);
    path3.close();
    canvas.drawPath(path3, paint3);
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}

class WaveHeaderWidget extends StatelessWidget {
  final double height;
  final Widget child;

  const WaveHeaderWidget({
    super.key,
    required this.height,
    required this.child,
  });

  @override
  Widget build(BuildContext context) {
    const double waveHeight = 130.0;
    final double solidHeight = (height - waveHeight).clamp(180.0, 700.0);

    return SizedBox(
      width: double.infinity,
      child: Column(
        children: [
          // Solid Royal Blue Top Banner
          Container(
            width: double.infinity,
            height: solidHeight,
            decoration: const BoxDecoration(
              gradient: LinearGradient(
                colors: [
                  AppTheme.primaryRoyalBlue,
                  Color(0xFF1E3B8A),
                ],
                begin: Alignment.topCenter,
                end: Alignment.bottomCenter,
              ),
            ),
            child: SafeArea(
              bottom: false,
              child: child,
            ),
          ),

          // Exact Web SVG Mega S-Curve Wave Bottom Transition
          SizedBox(
            width: double.infinity,
            height: waveHeight,
            child: CustomPaint(
              painter: BottomWavePainter(),
            ),
          ),
        ],
      ),
    );
  }
}

// -------------------------------------------------------------
// 2. CURVED HEADER WIDGET (Model Poni Arc - Used for Dashboard)
// -------------------------------------------------------------
class CurvedHeaderWidget extends StatelessWidget {
  final double height;
  final Widget child;

  const CurvedHeaderWidget({
    super.key,
    required this.height,
    required this.child,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      height: height,
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [
            AppTheme.primaryRoyalBlue,
            Color(0xFF1E3B8A),
          ],
          begin: Alignment.topCenter,
          end: Alignment.bottomCenter,
        ),
        borderRadius: const BorderRadius.vertical(
          bottom: Radius.circular(36), // Model Poni Arc
        ),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF1E3B8A).withOpacity(0.22),
            blurRadius: 20,
            offset: const Offset(0, 10),
          ),
        ],
      ),
      child: Stack(
        children: [
          // Ambient Glow Orbs
          Positioned(
            top: -40,
            right: -30,
            child: Container(
              width: 180,
              height: 180,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: Colors.white.withOpacity(0.06),
              ),
            ),
          ),
          Positioned(
            bottom: 10,
            left: -40,
            child: Container(
              width: 150,
              height: 150,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: const Color(0xFF60A5FA).withOpacity(0.1),
              ),
            ),
          ),

          // Header Content Area
          SafeArea(
            bottom: false,
            child: child,
          ),
        ],
      ),
    );
  }
}
