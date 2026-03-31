import 'package:get/get.dart';
import '../data/api_service.dart';
import '../models/exam_model.dart';
import '../models/question_model.dart';

class ExamController extends GetxController {
  final ApiService _apiService = ApiService();
  var exams = <ExamModel>[].obs;
  var isLoading = false.obs;
  var currentExam = Rxn<ExamModel>();

  Future<void> fetchExams() async {
    isLoading.value = true;
    try {
      final response = await _apiService.get('/exams');
      if (response.statusCode == 200) {
        var data = response.data['data'] as List; // Paginated list
        exams.value = data.map((json) => ExamModel.fromJson(json)).toList();
      }
    } catch (e) {
      Get.snackbar('Error', 'Failed to fetch exams: ${e.toString()}');
    } finally {
      isLoading.value = false;
    }
  }

  Future<bool> storeExam(Map<String, dynamic> examData) async {
    isLoading.value = true;
    try {
      final response = await _apiService.post('/exams', data: examData);
      if (response.statusCode == 201 || response.statusCode == 200) {
        var newExam = ExamModel.fromJson(response.data['exam']);
        exams.insert(0, newExam);
        currentExam.value = newExam;
        Get.snackbar('Success', 'Exam created successfully');
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to create exam: ${e.toString()}');
      return false;
    } finally {
      isLoading.value = false;
    }
  }

  Future<bool> updateExam(int id, Map<String, dynamic> examData) async {
    isLoading.value = true;
    try {
      final response = await _apiService.put('/exams/$id', data: examData);
      if (response.statusCode == 200) {
        var updatedExam = ExamModel.fromJson(response.data['exam']);
        int index = exams.indexWhere((e) => e.id == id);
        if (index != -1) exams[index] = updatedExam;
        if (currentExam.value?.id == id) currentExam.value = updatedExam;
        Get.snackbar('Success', 'Exam updated successfully');
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to update exam: ${e.toString()}');
      return false;
    } finally {
      isLoading.value = false;
    }
  }

  Future<bool> deleteExam(int id) async {
    isLoading.value = true;
    try {
      final response = await _apiService.delete('/exams/$id');
      if (response.statusCode == 200) {
        exams.removeWhere((e) => e.id == id);
        Get.snackbar('Success', 'Exam deleted successfully');
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to delete exam: ${e.toString()}');
      return false;
    } finally {
      isLoading.value = false;
    }
  }

  Future<ExamModel?> getExamDetails(int id) async {
    isLoading.value = true;
    try {
      final response = await _apiService.get('/exams/$id');
      if (response.statusCode == 200) {
        currentExam.value = ExamModel.fromJson(response.data);
        return currentExam.value;
      }
    } catch (e) {
      Get.snackbar('Error', 'Failed to fetch exam details');
    } finally {
      isLoading.value = false;
    }
    return null;
  }

  Future<bool> syncQuestions(int examId, List<Map<String, dynamic>> questions) async {
    isLoading.value = true;
    try {
      final response = await _apiService.post('/exams/$examId/sync-questions', data: {
        'questions': questions,
      });
      if (response.statusCode == 200) {
        currentExam.value = ExamModel.fromJson(response.data['exam']);
        Get.snackbar('Success', 'Questions selected successfully');
        
        // Update list model if exists
        int index = exams.indexWhere((e) => e.id == examId);
        if (index != -1) exams[index] = currentExam.value!;

        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to sync questions: ${e.toString()}');
      return false;
    } finally {
      isLoading.value = false;
    }
  }

  Future<List<QuestionModel>> fetchAvailableQuestions(int subjectId, {String? type, String? difficulty}) async {
    isLoading.value = true;
    try {
      String path = '/questions?subject_id=$subjectId&per_page=100';
      if (type != null && type.isNotEmpty && type != 'All') path += '&type=$type';
      if (difficulty != null && difficulty.isNotEmpty && difficulty != 'All') path += '&difficulty=$difficulty';

      final response = await _apiService.get(path);
      if (response.statusCode == 200) {
        var data = response.data['data'] as List;
        return data.map((json) => QuestionModel.fromJson(json)).toList();
      }
    } catch (e) {
      Get.snackbar('Error', 'Failed to fetch available questions');
    } finally {
      isLoading.value = false;
    }
    return [];
  }
}
