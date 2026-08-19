import 'package:flutter/material.dart';
import '../services/api_service.dart';

class TamuProvider with ChangeNotifier {
  List<dynamic> _tamuList = [];
  Map<String, dynamic> _stats = {};
  bool _isLoading = false;
  String _activeFilter = 'today';

  List<dynamic> get tamuList => _tamuList;
  Map<String, dynamic> get stats => _stats;
  bool get isLoading => _isLoading;
  String get activeFilter => _activeFilter;

  Future<void> fetchTamu({String filter = 'today', String? search}) async {
    _activeFilter = filter;
    _isLoading = true;
    notifyListeners();

    try {
      final res = await ApiService.getTamu(filter: filter, search: search);
      if (res['success'] == true) {
        if (res['data'] != null) {
          _tamuList = res['data'];
        }
        if (res['stats'] != null) {
          _stats = {
            ..._stats,
            ...res['stats'],
          };
        }
      }
    } catch (_) {}

    _isLoading = false;
    notifyListeners();
  }

  void clearData() {
    _tamuList = [];
    _stats = {};
    notifyListeners();
  }
}
