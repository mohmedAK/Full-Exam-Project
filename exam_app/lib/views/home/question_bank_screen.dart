import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../controllers/question_manage_controller.dart';
import '../../models/question_model.dart';

class QuestionBankScreen extends StatelessWidget {
  const QuestionBankScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final QuestionManageController controller = Get.put(QuestionManageController());

    WidgetsBinding.instance.addPostFrameCallback((_) {
      controller.fetchQuestions();
    });

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Text('Question Bank', style: GoogleFonts.outfit(fontWeight: FontWeight.bold)),
        backgroundColor: Colors.white,
        elevation: 0,
      ),
      body: Column(
        children: [
          _buildFilterBar(controller),
          Expanded(
            child: Obx(() {
              if (controller.isLoading.value && controller.questions.isEmpty) {
                return const Center(child: CircularProgressIndicator());
              }
              if (controller.questions.isEmpty) {
                return Center(child: Text('No questions found', style: GoogleFonts.outfit(color: Colors.grey)));
              }
              return ListView.builder(
                padding: const EdgeInsets.all(16),
                itemCount: controller.questions.length,
                itemBuilder: (context, index) {
                  final question = controller.questions[index];
                  return _buildQuestionCard(question);
                },
              );
            }),
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => Get.toNamed('/question-form'),
        backgroundColor: const Color(0xFF10B981),
        child: const Icon(Icons.add, color: Colors.white),
      ),
    );
  }

  Widget _buildFilterBar(QuestionManageController controller) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      color: Colors.white,
      child: SingleChildScrollView(
        scrollDirection: Axis.horizontal,
        child: Row(
          children: [
            _buildFilterChip('All', null, controller),
            _buildFilterChip('MCQ', 'mcq', controller),
            _buildFilterChip('T/F', 'true_false', controller),
            _buildFilterChip('Essay', 'essay', controller),
          ],
        ),
      ),
    );
  }

  Widget _buildFilterChip(String label, String? type, QuestionManageController controller) {
    return Padding(
      padding: const EdgeInsets.only(right: 8.0),
      child: ActionChip(
        label: Text(label, style: GoogleFonts.outfit(fontSize: 12)),
        onPressed: () => controller.fetchQuestions(type: type),
        backgroundColor: Colors.grey[100],
      ),
    );
  }

  Widget _buildQuestionCard(QuestionModel question) {
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      elevation: 0,
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(color: _getTypeColor(question.type), borderRadius: BorderRadius.circular(8)),
                  child: Text(question.type.replaceAll('_', ' ').toUpperCase(), style: const TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.bold)),
                ),
                Text(question.difficulty.toUpperCase(), style: GoogleFonts.outfit(fontSize: 10, color: Colors.grey, fontWeight: FontWeight.bold)),
              ],
            ),
            const SizedBox(height: 12),
            Text(question.text, style: GoogleFonts.outfit(fontSize: 15, fontWeight: FontWeight.w600)),
            const SizedBox(height: 12),
            Row(
              mainAxisAlignment: MainAxisAlignment.end,
              children: [
                IconButton(
                  icon: const Icon(Icons.edit, size: 20, color: Color(0xFF6366F1)),
                  onPressed: () => Get.toNamed('/question-form', arguments: question),
                ),
                IconButton(
                  icon: const Icon(Icons.delete, size: 20, color: Colors.redAccent),
                  onPressed: () => _confirmDelete(question),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Color _getTypeColor(String type) {
    switch (type) {
      case 'mcq': return const Color(0xFF6366F1);
      case 'true_false': return const Color(0xFF10B981);
      case 'essay': return const Color(0xFFF59E0B);
      default: return Colors.grey;
    }
  }

  void _confirmDelete(QuestionModel question) {
    Get.dialog(
      AlertDialog(
        title: const Text('Delete Question?'),
        content: const Text('This action cannot be undone.'),
        actions: [
          TextButton(onPressed: () => Get.back(), child: const Text('Cancel')),
          TextButton(onPressed: () {
            Get.back();
            Get.find<QuestionManageController>().deleteQuestion(question.id);
          }, child: const Text('Delete', style: TextStyle(color: Colors.redAccent))),
        ],
      ),
    );
  }
}
