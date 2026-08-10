class UserModel {
  final int id;
  final String name;
  final String email;
  final String? nip;
  final int? bidangId;
  final String bidangName;
  final List<String> roles;
  final bool isSuperAdmin;

  UserModel({
    required this.id,
    required this.name,
    required this.email,
    this.nip,
    this.bidangId,
    required this.bidangName,
    required this.roles,
    required this.isSuperAdmin,
  });

  factory UserModel.fromJson(Map<String, dynamic> json) {
    return UserModel(
      id: json['id'] ?? 0,
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      nip: json['nip'],
      bidangId: json['bidang_id'],
      bidangName: json['bidang_name'] ?? 'Semua Bidang',
      roles: List<String>.from(json['roles'] ?? []),
      isSuperAdmin: json['is_super_admin'] ?? false,
    );
  }

  bool hasRole(String roleName) {
    return roles.contains(roleName);
  }
}
