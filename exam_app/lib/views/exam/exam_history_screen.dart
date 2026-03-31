import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../controllers/exam_controller.dart';
import '../../utils/constants.dart';
import 'exam_form_screen.dart';

class ExamHistoryScreen extends StatefulWidget {
  const ExamHistoryScreen({super.key});

  @override
  State<ExamHistoryScreen> createState() => _ExamHistoryScreenState();
}

class _ExamHistoryScreenState extends State<ExamHistoryScreen> {
  final ExamController controller = Get.put(ExamController());

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      controller.fetchExams();
    });
  }

  void _showExamOptions(BuildContext context, dynamic exam) {
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return SafeArea(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                margin: const EdgeInsets.only(top: 8, bottom: 16),
                width: 40,
                height: 4,
                decoration: BoxDecoration(color: Colors.grey[300], borderRadius: BorderRadius.circular(2)),
              ),
              Text(exam.title, style: GoogleFonts.outfit(fontSize: 18, fontWeight: FontWeight.bold)),
              const SizedBox(height: 16),
              ListTile(
                leading: const Icon(Icons.edit, color: Colors.blue),
                title: Text('Edit Exam Details', style: GoogleFonts.outfit()),
                onTap: () async {
                  Get.back();
                  var refreshed = await Get.to(() => ExamFormScreen(exam: exam));
                  if (refreshed == true) controller.fetchExams();
                },
              ),
              ListTile(
                leading: const Icon(Icons.library_add_check, color: Colors.green),
                title: Text('Manage Questions', style: GoogleFonts.outfit()),
                onTap: () async {
                  Get.back();
                  controller.currentExam.value = exam;
                  await Get.toNamed('/select-questions', arguments: {'examId': exam.id, 'subjectId': exam.subjectId});
                },
              ),
              ListTile(
                leading: const Icon(Icons.picture_as_pdf, color: Colors.indigo),
                title: Text('View PDF Document', style: GoogleFonts.outfit()),
                onTap: () {
                  Get.back();
                  Get.toNamed('/pdf-viewer', arguments: {
                    'url': '${AppConstants.baseUrl}/exams/${exam.id}/pdf',
                    'title': '${exam.title} - Preview'
                  });
                },
              ),
              ListTile(
                leading: const Icon(Icons.delete, color: Colors.red),
                title: Text('Delete Exam', style: GoogleFonts.outfit()),
                onTap: () {
                  Get.back();
                  Get.defaultDialog(
                    title: 'Delete Exam',
                    middleText: 'Are you sure you want to delete this exam?',
                    textConfirm: 'Delete',
                    textCancel: 'Cancel',
                    confirmTextColor: Colors.white,
                    buttonColor: Colors.redAccent,
                    onConfirm: () async {
                      Get.back();
                      await controller.deleteExam(exam.id);
                    },
                  );
                },
              ),
              const SizedBox(height: 16),
            ],
          ),
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Text('Exams', style: GoogleFonts.outfit(fontWeight: FontWeight.bold, color: Colors.black87)),
        backgroundColor: Colors.white,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black87),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh, color: Colors.black54),
            onPressed: () => controller.fetchExams(),
          )
        ],
      ),
      floatingActionButton: FloatingActionButton(
        backgroundColor: const Color(0xFF6366F1),
        child: const Icon(Icons.add, color: Colors.white),
        onPressed: () async {
          var refreshed = await Get.toNamed('/exam-form');
          if (refreshed == true) controller.fetchExams();
        },
      ),
      body: Obx(() {
        if (controller.isLoading.value && controller.exams.isEmpty) {
          return const Center(child: CircularProgressIndicator());
        }
        if (controller.exams.isEmpty) {
          return Center(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(Icons.assignment, size: 64, color: Colors.grey[300]),
                const SizedBox(height: 16),
                Text('No exams created yet', style: GoogleFonts.outfit(color: Colors.grey)),
              ],
            ),
          );
        }
        return ListView.builder(
          padding: const EdgeInsets.all(16),
          itemCount: controller.exams.length,
          itemBuilder: (context, index) {
            final exam = controller.exams[index];
            return Card(
              margin: const EdgeInsets.only(bottom: 12),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
              elevation: 0,
              child: ListTile(
                contentPadding: const EdgeInsets.all(16),
                leading: Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(color: const Color(0xFFEEF2FF), borderRadius: BorderRadius.circular(12)),
                  child: const Icon(Icons.description, color: Color(0xFF6366F1)),
                ),
                title: Text(exam.title, style: GoogleFonts.outfit(fontWeight: FontWeight.bold)),
                subtitle: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(exam.subject?.name ?? 'Unknown Subject', style: GoogleFonts.outfit(fontSize: 13, color: const Color(0xFF64748B))),
                    const SizedBox(height: 4),
                    Text(
                      'Generated: ${exam.createdAt.day}/${exam.createdAt.month}/${exam.createdAt.year}',
                      style: GoogleFonts.outfit(fontSize: 12, color: Colors.grey),
                    ),
                  ],
                ),
                trailing: const Icon(Icons.more_vert),
                onTap: () => _showExamOptions(context, exam),
              ),
            );
          },
        );
      }),
    );
  }

}
