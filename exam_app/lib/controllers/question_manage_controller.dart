import 'package:get/get.dart';
import '../data/api_service.dart';
import '../models/question_model.dart';

class QuestionManageController extends GetxController {
  final ApiService _apiService = Get.find<ApiService>();

  var questions = <QuestionModel>[].obs;
  var isLoading = false.obs;
  var currentPage = 1.obs;
  var lastPage = 1.obs;

  Future<void> fetchQuestions({
    int? subjectId,
    int? chapterId,
    String? type,
    String? difficulty,
    int page = 1,
  }) async {
    isLoading.value = true;
    try {
      final response = await _apiService.get(
        '/questions',
        queryParameters: {
          'subject_id': ?subjectId,
          'chapter_id': ?chapterId,
          'type': ?type,
          'difficulty': ?difficulty,
          'page': page,
        },
      );

      if (response.statusCode == 200) {
        var data = response.data['data'] as List;
        questions.value = data
            .map((json) => QuestionModel.fromJson(json))
            .toList();
        currentPage.value = response.data['current_page'];
        lastPage.value = response.data['last_page'];
      }
    } catch (e) {
      Get.snackbar('Error', 'Failed to fetch questions: ${e.toString()}');
    } finally {
      isLoading.value = false;
    }
  }

  Future<bool> createQuestion(Map<String, dynamic> data) async {
    isLoading.value = true;
    try {
      final response = await _apiService.post('/questions', data: data);
      if (response.statusCode == 201) {
        fetchQuestions();
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to create question: ${e.toString()}');
      return false;
    } finally {
      isLoading.value = false;
    }
  }

  Future<bool> updateQuestion(int id, Map<String, dynamic> data) async {
    isLoading.value = true;
    try {
      final response = await _apiService.put('/questions/$id', data: data);
      if (response.statusCode == 200) {
        fetchQuestions();
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to update question: ${e.toString()}');
      return false;
    } finally {
      isLoading.value = false;
    }
  }

  Future<bool> deleteQuestion(int id) async {
    isLoading.value = true;
    try {
      final response = await _apiService.delete('/questions/$id');
      if (response.statusCode == 204 || response.statusCode == 200) {
        fetchQuestions();
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to delete question: ${e.toString()}');
      return false;
    } finally {
      isLoading.value = false;
    }
  }
}
