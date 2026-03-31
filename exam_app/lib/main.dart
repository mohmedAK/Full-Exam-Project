import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import 'views/auth/login_screen.dart';
import 'views/home/home_screen.dart';
import 'views/home/subject_list_screen.dart';
import 'views/home/subject_form_screen.dart';
import 'views/home/subject_detail_screen.dart';
import 'views/home/question_selection_screen.dart';
import 'views/exam/exam_history_screen.dart';
import 'views/exam/exam_form_screen.dart';
import 'views/home/question_bank_screen.dart';
import 'views/home/question_form_screen.dart';
import 'views/exam/pdf_viewer_screen.dart';
import 'data/api_service.dart';
import 'controllers/auth_controller.dart';
import 'controllers/subject_controller.dart';
import 'controllers/question_manage_controller.dart';
import 'utils/translations.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  Get.put(ApiService(), permanent: true);
  Get.put(SubjectController(), permanent: true);
  Get.put(AuthController(), permanent: true);
  Get.lazyPut(() => QuestionManageController());
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    final authController = Get.find<AuthController>();

    return GetMaterialApp(
      title: 'Exam Management System',
      debugShowCheckedModeBanner: false,
      translations: AppTranslations(),
      locale: Get.deviceLocale,
      fallbackLocale: const Locale('en', 'US'),
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: const Color(0xFF6366F1)),
        useMaterial3: true,
        textTheme: GoogleFonts.outfitTextTheme(),
      ),
      initialRoute: authController.isLoggedIn.value ? '/home' : '/login',
      getPages: [
        GetPage(name: '/login', page: () => const LoginScreen()),
        GetPage(name: '/home', page: () => const HomeScreen()),
        GetPage(name: '/subjects-list', page: () => const SubjectListScreen()),
        GetPage(name: '/subject-details', page: () => const SubjectDetailScreen()),
        GetPage(name: '/subject-form', page: () => const SubjectFormScreen()),
        GetPage(name: '/select-questions', page: () => const QuestionSelectionScreen()),
        GetPage(name: '/exam-form', page: () => const ExamFormScreen()),
        GetPage(name: '/exam-history', page: () => const ExamHistoryScreen()),
        GetPage(name: '/question-bank', page: () => const QuestionBankScreen()),
        GetPage(name: '/question-form', page: () => const QuestionFormScreen()),
        GetPage(name: '/pdf-viewer', page: () => const PdfViewerScreen()),
      ],
    );
  }
}
