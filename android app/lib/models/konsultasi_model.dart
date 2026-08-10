class KonsultasiModel {
  final int id;
  final String kodeTiket;
  final String namaPemohon;
  final String? nipPemohon;
  final String? instansiPemohon;
  final String? noHpPemohon;
  final String judul;
  final String deskripsi;
  final String? lastMessageText;
  final String status;
  final String? metodePenanganan;
  final String? jadwalPertemuan;
  final String? linkGmeet;
  final String? catatanStaff;
  final String? kategoriName;
  final String? bidangName;
  final String? staffName;
  final int? staffId;
  final String createdAt;

  KonsultasiModel({
    required this.id,
    required this.kodeTiket,
    required this.namaPemohon,
    this.nipPemohon,
    this.instansiPemohon,
    this.noHpPemohon,
    required this.judul,
    required this.deskripsi,
    this.lastMessageText,
    required this.status,
    this.metodePenanganan,
    this.jadwalPertemuan,
    this.linkGmeet,
    this.catatanStaff,
    this.kategoriName,
    this.bidangName,
    this.staffName,
    this.staffId,
    required this.createdAt,
  });

  factory KonsultasiModel.fromJson(Map<String, dynamic> json) {
    String? msgSnippet;
    if (json['last_message'] != null && json['last_message']['message'] != null) {
      msgSnippet = json['last_message']['message'];
    } else if (json['messages'] != null && json['messages'] is List && (json['messages'] as List).isNotEmpty) {
      msgSnippet = json['messages'].last['message'];
    } else {
      msgSnippet = json['deskripsi'];
    }

    return KonsultasiModel(
      id: json['id'] ?? 0,
      kodeTiket: json['kode_tiket'] ?? '',
      namaPemohon: json['nama_pemohon'] ?? '',
      nipPemohon: json['nip_pemohon'],
      instansiPemohon: json['instansi_pemohon'],
      noHpPemohon: json['no_hp_pemohon'],
      judul: json['judul'] ?? '',
      deskripsi: json['deskripsi'] ?? '',
      lastMessageText: msgSnippet,
      status: json['status'] ?? 'submitted',
      metodePenanganan: json['metode_penanganan'],
      jadwalPertemuan: json['jadwal_pertemuan'],
      linkGmeet: json['link_gmeet'],
      catatanStaff: json['catatan_staff'],
      kategoriName: json['kategori']?['nama_kategori'] ?? 'Umum',
      bidangName: json['bidang']?['nama_bidang'] ?? 'BKPSDM',
      staffName: json['staff']?['name'] ?? 'Staf Pelaksana',
      staffId: json['staff_id'],
      createdAt: json['created_at'] ?? '',
    );
  }

  String get statusLabel {
    switch (status) {
      case 'submitted':
        return 'Permohonan Baru';
      case 'in_chat':
        return 'Sesi Chat Aktif';
      case 'scheduled_gmeet':
        return 'Google Meet';
      case 'scheduled_office':
        return 'Tatap Muka';
      case 'transferred':
        return 'Dialihkan';
      case 'closed':
        return 'Selesai';
      default:
        return status.toUpperCase();
    }
  }
}
