class TamuModel {
  final int id;
  final String nama;
  final String? nipNik;
  final String? instansi;
  final String? keperluan;
  final String? noHp;
  final String createdAt;

  TamuModel({
    required this.id,
    required this.nama,
    this.nipNik,
    this.instansi,
    this.keperluan,
    this.noHp,
    required this.createdAt,
  });

  factory TamuModel.fromJson(Map<String, dynamic> json) {
    return TamuModel(
      id: json['id'] ?? 0,
      nama: json['nama'] ?? '',
      nipNik: json['nip_nik'] ?? json['nip'],
      instansi: json['instansi'] ?? '',
      keperluan: json['keperluan'] ?? '',
      noHp: json['no_hp'] ?? json['telepon'],
      createdAt: json['created_at'] ?? '',
    );
  }
}
