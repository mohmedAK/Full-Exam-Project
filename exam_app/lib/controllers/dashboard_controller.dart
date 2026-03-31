import 'package:get/get.dart';
import '../data/api_service.dart';

class DashboardController extends GetxController {
  final ApiService _apiService = Get.find<ApiService>();

  var stats = {
    'subjects_count': 0,
    'questions_count': 0,
    'templates_count': 0,
    'exams_count': 0,
  }.obs;

  var isLoading = false.obs;

  @override
  void onInit() {
    super.onInit();
    fetchStats();
  }

  Future<void> fetchStats() async {
    isLoading.value = true;
    try {
      final response = await _apiService.get('/dashboard');
      if (response.statusCode == 200) {
        stats.value = Map<String, int>.from(response.data);
      }
    } catch (e) {
      print('Dashboard error: $e');
    } finally {
      isLoading.value = false;
    }
  }
}
