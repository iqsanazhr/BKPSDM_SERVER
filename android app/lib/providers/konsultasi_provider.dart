import 'dart:async';
import 'dart:io';
import 'package:flutter/material.dart';
import '../models/konsultasi_model.dart';
import '../models/message_model.dart';
import '../services/api_service.dart';
import '../services/notification_service.dart';

class KonsultasiProvider with ChangeNotifier {
  Map<String, dynamic> _stats = {};
  List<KonsultasiModel> _konsultasiList = [];
  bool _isLoadingList = false;
  String _activeStatus = 'all';
  String _activeScope = 'my'; // 'my', 'bidang', 'all'

  KonsultasiModel? _activeKonsultasi;
  List<MessageModel> _activeMessages = [];
  final bool _isLoadingMessages = false;
  bool _isSendingMessage = false;

  Timer? _chatPollTimer;

  Map<String, dynamic> get stats => _stats;
  List<KonsultasiModel> get konsultasiList => _konsultasiList;
  bool get isLoadingList => _isLoadingList;
  String get activeStatus => _activeStatus;
  String get activeScope => _activeScope;

  KonsultasiModel? get activeKonsultasi => _activeKonsultasi;
  List<MessageModel> get activeMessages => _activeMessages;
  bool get isLoadingMessages => _isLoadingMessages;
  bool get isSendingMessage => _isSendingMessage;

  Future<void> fetchDashboardStats() async {
    try {
      final res = await ApiService.getDashboardStats();
      if (res['success'] == true && res['stats'] != null) {
        _stats = {
          ..._stats,
          ...res['stats'],
        };
        notifyListeners();
      }
    } catch (_) {}
  }

  Future<void> fetchKonsultasi({String? status, String? scope, String? search}) async {
    if (status != null) _activeStatus = status;
    if (scope != null) _activeScope = scope;
    _isLoadingList = true;
    notifyListeners();

    try {
      final res = await ApiService.getKonsultasi(
        status: _activeStatus,
        scope: _activeScope,
        search: search,
      );
      if (res['success'] == true) {
        if (res['counts'] != null) {
          _stats = {
            ..._stats,
            'konsultasi_all': res['counts']['all'] ?? 0,
            'konsultasi_submitted': res['counts']['submitted'] ?? 0,
            'konsultasi_in_chat': res['counts']['in_chat'] ?? 0,
            'konsultasi_scheduled': res['counts']['scheduled'] ?? 0,
            'konsultasi_transferred': res['counts']['transferred'] ?? 0,
            'konsultasi_closed': res['counts']['closed'] ?? 0,
          };
        }
        if (res['data'] != null) {
          final List list = res['data']['data'] ?? [];
          _konsultasiList = list.map((e) => KonsultasiModel.fromJson(e)).toList();
        }
      }
    } catch (_) {}

    _isLoadingList = false;
    notifyListeners();
  }

  Future<void> fetchMessages(int konsultasiId) async {
    try {
      final res = await ApiService.getMessages(konsultasiId);
      if (res['success'] == true) {
        bool changed = false;
        if (res['konsultasi'] != null) {
          _activeKonsultasi = KonsultasiModel.fromJson(res['konsultasi']);
        }
        if (res['messages'] != null) {
          final List list = res['messages'];
          final newMessages = list.map((e) => MessageModel.fromJson(e)).toList();

          if (_activeMessages.length != newMessages.length) {
            changed = true;
          } else {
            for (int i = 0; i < newMessages.length; i++) {
              if (_activeMessages[i].id != newMessages[i].id ||
                  _activeMessages[i].message != newMessages[i].message) {
                changed = true;
                break;
              }
            }
          }

          if (changed && _activeMessages.isNotEmpty) {
            final lastMsg = newMessages.last;
            if (!lastMsg.isStaff) {
              NotificationService.getSetting('notif_konsultasi', defaultValue: true).then((enabled) {
                if (enabled) {
                  NotificationService.showNotification(
                    title: '💬 Pesan Baru Dari ASN',
                    body: '${lastMsg.senderName ?? "ASN"}: ${lastMsg.message}',
                  );
                }
              });
            }
          }

          if (changed || _activeMessages.isEmpty) {
            _activeMessages = newMessages;
            notifyListeners();
          }
        }
      }
    } catch (_) {}
  }

  void clearActiveChat() {
    stopChatPolling();
    _activeKonsultasi = null;
    _activeMessages = [];
    notifyListeners();
  }

  void startChatPolling(int konsultasiId) {
    stopChatPolling();
    _activeKonsultasi = null;
    _activeMessages = [];
    notifyListeners();
    fetchMessages(konsultasiId);
    _chatPollTimer = Timer.periodic(const Duration(seconds: 3), (_) {
      fetchMessages(konsultasiId);
    });
  }

  void stopChatPolling() {
    _chatPollTimer?.cancel();
    _chatPollTimer = null;
  }

  Future<bool> sendMessage({
    required int id,
    String? message,
    List<File>? attachments,
  }) async {
    _isSendingMessage = true;
    notifyListeners();

    try {
      final res = await ApiService.sendMessage(
        id: id,
        message: message,
        attachments: attachments,
      );
      _isSendingMessage = false;
      if (res['success'] == true) {
        await fetchMessages(id);
        fetchDashboardStats();
        notifyListeners();
        return true;
      }
    } catch (_) {
      _isSendingMessage = false;
      notifyListeners();
    }
    return false;
  }

  Future<bool> setSchedule({
    required int id,
    required String metodePenanganan,
    String? jadwalPertemuan,
    String? linkGmeet,
    String? catatanStaff,
  }) async {
    try {
      final res = await ApiService.setSchedule(
        id: id,
        metodePenanganan: metodePenanganan,
        jadwalPertemuan: jadwalPertemuan,
        linkGmeet: linkGmeet,
        catatanStaff: catatanStaff,
      );
      if (res['success'] == true) {
        await fetchMessages(id);
        fetchDashboardStats();
        return true;
      }
    } catch (_) {}
    return false;
  }

  Future<bool> closeKonsultasi(int id) async {
    try {
      final res = await ApiService.closeKonsultasi(id);
      if (res['success'] == true) {
        await fetchMessages(id);
        fetchDashboardStats();
        return true;
      }
    } catch (_) {}
    return false;
  }

  void clearData() {
    stopChatPolling();
    _stats = {};
    _konsultasiList = [];
    _activeKonsultasi = null;
    _activeMessages = [];
    notifyListeners();
  }

  @override
  void dispose() {
    stopChatPolling();
    super.dispose();
  }
}
