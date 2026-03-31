import 'package:get/get.dart';
import '../data/api_service.dart';
import '../models/subject_model.dart';
import '../models/question_model.dart';

import '../utils/constants.dart';

class SubjectController extends GetxController {
  final ApiService _apiService = Get.find<ApiService>();
  
  var subjects = <Subject>[].obs;
  var isLoadingSubjects = false.obs;
  var isLoadingChapters = false.obs;
  var isLoadingQuestions = false.obs;
  var chapters = <Chapter>[].obs;
  var questions = <QuestionModel>[].obs;


  @override
  void onInit() {
    super.onInit();
    fetchSubjects();
  }

  Future<void> fetchSubjects() async {
    isLoadingSubjects.value = true;
    try {
      final response = await _apiService.get(AppConstants.subjectsUrl);
      if (response.statusCode == 200) {
        var data = response.data as List;
        subjects.value = data.map((json) => Subject.fromJson(json)).toList();
      }
    } catch (e) {
      Get.snackbar('Error', 'Failed to fetch subjects: ${e.toString()}');
    } finally {
      isLoadingSubjects.value = false;
    }
  }

  Future<void> fetchChapters(int subjectId) async {
    isLoadingChapters.value = true;
    try {
      final response = await _apiService.get('${AppConstants.subjectsUrl}/$subjectId/chapters');
      if (response.statusCode == 200) {
        var data = response.data as List;
        chapters.value = data.map((json) => Chapter.fromJson(json)).toList();
      }
    } catch (e) {
      print('Error fetching chapters: $e');
      Get.snackbar('Error', 'Failed to fetch chapters: ${e.toString()}');
    } finally {
      isLoadingChapters.value = false;
    }
  }

  Future<void> fetchQuestions(int subjectId) async {
    isLoadingQuestions.value = true;
    try {
      print('=== FETCHING QUESTIONS for subject: $subjectId ===');
      final response = await _apiService.get('/questions', queryParameters: {
        'subject_id': subjectId,
      });
      
      if (response.statusCode == 200) {
        List data;
        if (response.data is Map && response.data['data'] != null) {
          data = response.data['data'] as List;
        } else if (response.data is List) {
          data = response.data as List;
        } else {
          data = [];
        }
        questions.value = data.map((json) => QuestionModel.fromJson(json)).toList();
      }
    } catch (e) {
      print('=== ERROR FETCHING QUESTIONS: $e ===');
      Get.snackbar('Error', 'Failed to fetch questions: ${e.toString()}');
    } finally {
      isLoadingQuestions.value = false;
    }
  }



  Future<bool> createSubject(Map<String, dynamic> data) async {
    isLoadingSubjects.value = true;
    try {
      final response = await _apiService.post('/subjects', data: data);
      if (response.statusCode == 201) {
        fetchSubjects();
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to create subject: ${e.toString()}');
      return false;
    } finally {
      isLoadingSubjects.value = false;
    }
  }

  Future<bool> updateSubject(int id, Map<String, dynamic> data) async {
    isLoadingSubjects.value = true;
    try {
      final response = await _apiService.put('/subjects/$id', data: data);
      if (response.statusCode == 200) {
        fetchSubjects();
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to update subject: ${e.toString()}');
      return false;
    } finally {
      isLoadingSubjects.value = false;
    }
  }

  Future<bool> deleteSubject(int id) async {
    isLoadingSubjects.value = true;
    try {
      final response = await _apiService.delete('/subjects/$id');
      if (response.statusCode == 204 || response.statusCode == 200) {
        fetchSubjects();
        return true;
      }
      return false;
    } catch (e) {
      Get.snackbar('Error', 'Failed to delete subject: ${e.toString()}');
      return false;
    } finally {
      isLoadingSubjects.value = false;
    }
  }
}


