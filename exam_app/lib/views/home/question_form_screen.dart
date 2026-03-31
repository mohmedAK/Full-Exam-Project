import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../controllers/question_manage_controller.dart';
import '../../controllers/subject_controller.dart';
import '../../models/question_model.dart';

class QuestionFormScreen extends StatefulWidget {
  const QuestionFormScreen({super.key});

  @override
  State<QuestionFormScreen> createState() => _QuestionFormScreenState();
}

class _QuestionFormScreenState extends State<QuestionFormScreen> {
  final QuestionManageController controller =
      Get.find<QuestionManageController>();
  final SubjectController subjectController = Get.find<SubjectController>();
  final QuestionModel? question = Get.arguments;

  final _formKey = GlobalKey<FormState>();
  late TextEditingController textController;
  String selectedType = 'mcq';
  String selectedDifficulty = 'medium';
  int? selectedSubjectId;
  int? selectedChapterId;
  List<Map<String, dynamic>> options = [];

  @override
  void initState() {
    super.initState();
    textController = TextEditingController(text: question?.text ?? '');
    selectedType = question?.type ?? 'mcq';
    selectedDifficulty = question?.difficulty ?? 'medium';
    selectedSubjectId = question?.subjectId;
    selectedChapterId = question?.chapterId;

    if (question != null) {
      options = question!.options
          .map((o) => {'text': o.text, 'is_correct': o.isCorrect})
          .toList();
    } else {
      _resetOptions();
    }
  }

  void _resetOptions() {
    if (selectedType == 'mcq') {
      options = [
        {'text': '', 'is_correct': true},
        {'text': '', 'is_correct': false},
        {'text': '', 'is_correct': false},
        {'text': '', 'is_correct': false},
      ];
    } else if (selectedType == 'true_false') {
      options = [
        {'text': 'True', 'is_correct': true},
        {'text': 'False', 'is_correct': false},
      ];
    } else {
      options = [];
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: Text(
          question == null ? 'New Question' : 'Edit Question',
          style: GoogleFonts.outfit(fontWeight: FontWeight.bold),
        ),
        backgroundColor: Colors.white,
        elevation: 0,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildLabel('Subject'),
              DropdownButtonFormField<int>(
                initialValue: selectedSubjectId,
                items: subjectController.subjects
                    .map(
                      (s) => DropdownMenuItem(value: s.id, child: Text(s.name)),
                    )
                    .toList(),
                onChanged: (val) => setState(() => selectedSubjectId = val),
                decoration: _buildInputDecoration('Select Subject'),
                validator: (val) => val == null ? 'Required' : null,
              ),
              const SizedBox(height: 20),

              _buildLabel('Question Type'),
              DropdownButtonFormField<String>(
                initialValue: selectedType,
                items: const [
                  DropdownMenuItem(
                    value: 'mcq',
                    child: Text('Multiple Choice'),
                  ),
                  DropdownMenuItem(
                    value: 'true_false',
                    child: Text('True / False'),
                  ),
                  DropdownMenuItem(value: 'essay', child: Text('Essay')),
                ],
                onChanged: (val) {
                  setState(() {
                    selectedType = val!;
                    _resetOptions();
                  });
                },
                decoration: _buildInputDecoration(''),
              ),
              const SizedBox(height: 20),

              _buildLabel('Question Text'),
              TextFormField(
                controller: textController,
                maxLines: 3,
                decoration: _buildInputDecoration('Enter question text'),
                validator: (val) => val!.isEmpty ? 'Required' : null,
              ),
              const SizedBox(height: 20),

              _buildLabel('Difficulty'),
              SegmentedButton<String>(
                segments: const [
                  ButtonSegment(value: 'easy', label: Text('Easy')),
                  ButtonSegment(value: 'medium', label: Text('Med')),
                  ButtonSegment(value: 'hard', label: Text('Hard')),
                ],
                selected: {selectedDifficulty},
                onSelectionChanged: (val) =>
                    setState(() => selectedDifficulty = val.first),
              ),
              const SizedBox(height: 32),

              if (selectedType != 'essay') ...[
                _buildLabel('Options (Check correct one)'),
                ...options.asMap().entries.map((entry) {
                  Map<String, dynamic> option = entry.value;
                  return Padding(
                    padding: const EdgeInsets.only(bottom: 12),
                    child: Row(
                      children: [
                        Checkbox(
                          value: option['is_correct'],
                          onChanged: (val) {
                            setState(() {
                              for (var o in options) {
                                o['is_correct'] = false;
                              }
                              option['is_correct'] = val;
                            });
                          },
                        ),
                        Expanded(
                          child: TextFormField(
                            initialValue: option['text'],
                            onChanged: (val) => option['text'] = val,
                            decoration: _buildInputDecoration('Option text'),
                            enabled: selectedType == 'mcq',
                          ),
                        ),
                      ],
                    ),
                  );
                }),
              ],

              const SizedBox(height: 40),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _save,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF10B981),
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                  child: Text(
                    'Save Question',
                    style: GoogleFonts.outfit(
                      fontSize: 18,
                      color: Colors.white,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  InputDecoration _buildInputDecoration(String hint) {
    return InputDecoration(
      hintText: hint,
      filled: true,
      fillColor: const Color(0xFFF8FAFC),
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: BorderSide.none,
      ),
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
    );
  }

  Widget _buildLabel(String text) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8.0),
      child: Text(
        text,
        style: GoogleFonts.outfit(
          fontWeight: FontWeight.w600,
          color: const Color(0xFF1E293B),
        ),
      ),
    );
  }

  void _save() async {
    if (_formKey.currentState!.validate()) {
      if (selectedSubjectId == null) {
        Get.snackbar('Error', 'Please select a subject');
        return;
      }

      final data = {
        'subject_id': selectedSubjectId,
        'chapter_id': selectedChapterId ?? 1, // Defaulting for demo
        'type': selectedType,
        'text': textController.text,
        'difficulty': selectedDifficulty,
        'options': options,
      };

      bool success;
      if (question == null) {
        success = await controller.createQuestion(data);
      } else {
        success = await controller.updateQuestion(question!.id, data);
      }

      if (success) {
        Get.back();
        Get.snackbar('Success', 'Question saved successfully');
      }
    }
  }
}
