import 'package:get/get.dart';

class AppTranslations extends Translations {
  @override
  Map<String, Map<String, String>> get keys => {
    'en': {
      'login': 'Login',
      'email': 'Email',
      'password': 'Password',
      'subjects': 'Subjects',
      'chapters': 'Chapters',
      'generate_exam': 'Generate Exam',
      'select_template': 'Select Template',
      'exam_generated': 'Exam Generated!',
      'download_pdf': 'Download PDF',
      'back_home': 'Back to Home',
    },
    'ar': {
      'login': 'تسجيل الدخول',
      'email': 'البريد الإلكتروني',
      'password': 'كلمة المرور',
      'subjects': 'المواد الدراسية',
      'chapters': 'الفصول',
      'generate_exam': 'توليد امتحان',
      'select_template': 'اختر نموذج',
      'exam_generated': 'تم توليد الامتحان!',
      'download_pdf': 'تحميل PDF',
      'back_home': 'العودة للرئيسية',
    },
  };
}
