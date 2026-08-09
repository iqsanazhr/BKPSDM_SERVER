import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class AppTheme {
  // Royal Blue Theme Colors from Layanan Online
  static const Color primaryRoyalBlue = Color(0xFF2B4BAB);
  static const Color darkNavy = Color(0xFF1E3B8A);
  static const Color accentBlue = Color(0xFF3B82F6);
  static const Color lightBlueBg = Color(0xFFEFF6FF);
  static const Color softBlueTint = Color(0xFFDBEAFE);
  static const Color borderBlue = Color(0xFFBFDBFE);
  
  // Backgrounds & Surface
  static const Color scaffoldBg = Color(0xFFF8FAFC);
  static const Color cardBg = Colors.white;

  // Text Colors
  static const Color textDark = Color(0xFF0F172A);
  static const Color textMedium = Color(0xFF334155);
  static const Color textMuted = Color(0xFF64748B);
  static const Color textLight = Color(0xFF94A3B8);

  // Status Colors (Matching Web Theme)
  static const Color statusYellowBg = Color(0xFFFEF3C7);
  static const Color statusYellowText = Color(0xFFD97706);
  
  static const Color statusBlueBg = Color(0xFFE0F2FE);
  static const Color statusBlueText = Color(0xFF0284C7);
  
  static const Color statusPurpleBg = Color(0xFFF3E8FF);
  static const Color statusPurpleText = Color(0xFF7E22CE);
  
  static const Color statusGreenBg = Color(0xFFD1FAE5);
  static const Color statusGreenText = Color(0xFF059669);

  // Box Shadow Styles
  static List<BoxShadow> softShadow = [
    BoxShadow(
      color: const Color(0xFF0F172A).withOpacity(0.06),
      blurRadius: 20,
      offset: const Offset(0, 8),
    ),
    BoxShadow(
      color: const Color(0xFF2B4BAB).withOpacity(0.04),
      blurRadius: 10,
      offset: const Offset(0, 2),
    ),
  ];

  static List<BoxShadow> heroGlowShadow = [
    BoxShadow(
      color: primaryRoyalBlue.withOpacity(0.35),
      blurRadius: 24,
      offset: const Offset(0, 10),
    ),
  ];

  // Flutter ThemeData
  static ThemeData get lightTheme {
    return ThemeData(
      useMaterial3: true,
      scaffoldBackgroundColor: scaffoldBg,
      colorScheme: ColorScheme.fromSeed(
        seedColor: primaryRoyalBlue,
        primary: primaryRoyalBlue,
        secondary: accentBlue,
        surface: cardBg,
        background: scaffoldBg,
      ),
      textTheme: GoogleFonts.plusJakartaSansTextTheme().copyWith(
        displayLarge: GoogleFonts.outfit(fontWeight: FontWeight.w800, color: textDark),
        displayMedium: GoogleFonts.outfit(fontWeight: FontWeight.w800, color: textDark),
        titleLarge: GoogleFonts.outfit(fontWeight: FontWeight.w700, color: textDark),
        titleMedium: GoogleFonts.plusJakartaSans(fontWeight: FontWeight.w700, color: textDark),
        bodyLarge: GoogleFonts.plusJakartaSans(color: textMedium),
        bodyMedium: GoogleFonts.plusJakartaSans(color: textMedium),
      ),
      appBarTheme: AppBarTheme(
        backgroundColor: primaryRoyalBlue,
        elevation: 0,
        centerTitle: false,
        iconTheme: const IconThemeData(color: Colors.white),
        titleTextStyle: GoogleFonts.outfit(
          fontSize: 18,
          fontWeight: FontWeight.bold,
          color: Colors.white,
        ),
      ),
      cardTheme: CardTheme(
        color: cardBg,
        elevation: 0,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(20),
          side: const BorderSide(color: Color(0xFFF1F5F9), width: 1.5),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: Colors.white,
        contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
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
          borderSide: const BorderSide(color: primaryRoyalBlue, width: 2),
        ),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: primaryRoyalBlue,
          foregroundColor: Colors.white,
          elevation: 4,
          shadowColor: primaryRoyalBlue.withOpacity(0.4),
          padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 14),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(14),
          ),
          textStyle: GoogleFonts.plusJakartaSans(
            fontWeight: FontWeight.w800,
            fontSize: 14,
          ),
        ),
      ),
    );
  }
}
