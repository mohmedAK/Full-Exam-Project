import 'package:get/get.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../data/api_service.dart';
import '../utils/constants.dart';
import 'package:dio/dio.dart';

class AuthController extends GetxController {
  final ApiService _apiService = ApiService();
  final FlutterSecureStorage _storage = const FlutterSecureStorage();

  var isLoading = false.obs;
  var isLoggedIn = false.obs;
  var userName = 'User'.obs;
  var userRole = 'teacher'.obs;

  bool get isAdmin => userRole.value == 'admin';

  @override
  void onInit() {
    super.onInit();
    checkLoginStatus();
  }

  Future<void> checkLoginStatus() async {
    String? token = await _storage.read(key: 'token');
    String? name = await _storage.read(key: 'user_name');
    String? role = await _storage.read(key: 'user_role');
    isLoggedIn.value = token != null;
    if (name != null) userName.value = name;
    if (role != null) userRole.value = role;
  }


  Future<bool> login(String email, String password) async {
    isLoading.value = true;
    try {
      final response = await _apiService.post(AppConstants.loginUrl, data: {
        'email': email,
        'password': password,
      });

      if (response.statusCode == 200) {
        String token = response.data['token'];
        String name = response.data['user']['name'];
        String role = response.data['user']['role'] ?? 'teacher';
        
        await _storage.write(key: 'token', value: token);
        await _storage.write(key: 'user_name', value: name);
        await _storage.write(key: 'user_role', value: role);
        
        userName.value = name;
        userRole.value = role;
        isLoggedIn.value = true;
        return true;
      }

      return false;
    } catch (e) {
      String errorMessage = 'Login failed';
      if (e is DioException && e.response?.data != null) {
        if (e.response?.data['message'] != null) {
          errorMessage = e.response?.data['message'];
        }
      } else {
        errorMessage = 'Login failed: ${e.toString()}';
      }
      Get.snackbar('Error', errorMessage);
      return false;
    } finally {
      isLoading.value = false;
    }
  }

  Future<void> logout() async {
    try {
      await _apiService.post(AppConstants.logoutUrl);
    } catch (e) {
      // Even if logout fails on server, we clear local storage
    }
    await _storage.delete(key: 'token');
    isLoggedIn.value = false;
    Get.offAllNamed('/login');
  }
}
