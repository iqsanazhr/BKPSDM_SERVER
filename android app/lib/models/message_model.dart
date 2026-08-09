import '../config/api_config.dart';

class MessageModel {
  final int id;
  final int konsultasiId;
  final int? senderId;
  final String senderType; // 'asn' or 'staff'
  final String message;
  final String? attachmentPath;
  final String? attachmentType;
  final String? attachmentUrl;
  final String? senderName;
  final String createdAt;

  MessageModel({
    required this.id,
    required this.konsultasiId,
    this.senderId,
    required this.senderType,
    required this.message,
    this.attachmentPath,
    this.attachmentType,
    this.attachmentUrl,
    this.senderName,
    required this.createdAt,
  });

  factory MessageModel.fromJson(Map<String, dynamic> json) {
    return MessageModel(
      id: json['id'] ?? 0,
      konsultasiId: json['konsultasi_id'] ?? 0,
      senderId: json['sender_id'],
      senderType: json['sender_type'] ?? 'asn',
      message: json['message'] ?? '',
      attachmentPath: json['attachment_path'],
      attachmentType: json['attachment_type'],
      attachmentUrl: json['attachment_url'],
      senderName: json['sender']?['name'],
      createdAt: json['created_at'] ?? '',
    );
  }

  bool get isStaff => senderType == 'staff';
  bool get isImage => attachmentType == 'image' || (attachmentPath != null && (attachmentPath!.toLowerCase().endsWith('.jpg') || attachmentPath!.toLowerCase().endsWith('.jpeg') || attachmentPath!.toLowerCase().endsWith('.png') || attachmentPath!.toLowerCase().endsWith('.webp')));

  String get fullAttachmentUrl {
    if (attachmentUrl != null && attachmentUrl!.isNotEmpty) {
      return attachmentUrl!;
    }
    if (attachmentPath != null && (attachmentPath!.startsWith('http://') || attachmentPath!.startsWith('https://'))) {
      return attachmentPath!;
    }
    return '${ApiConfig.storageUrl}${attachmentPath ?? ''}';
  }
}
