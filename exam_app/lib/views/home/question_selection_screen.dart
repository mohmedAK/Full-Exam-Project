import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../controllers/exam_controller.dart';
import '../../models/question_model.dart';
import '../../models/exam_model.dart';

class QuestionSelectionScreen extends StatefulWidget {
  const QuestionSelectionScreen({super.key});

  @override
  State<QuestionSelectionScreen> createState() => _QuestionSelectionScreenState();
}

class _QuestionSelectionScreenState extends State<QuestionSelectionScreen> {
  final ExamController _examController = Get.find<ExamController>();
  int examId = 0;
  int subjectId = 0;

  String selectedType = 'All';
  String selectedDifficulty = 'All';
  
  List<QuestionModel> availableQuestions = [];
  Map<int, TextEditingController> selectedQuestionMarks = {};
  
  bool isLoadingQuestions = true;

  @override
  void initState() {
    super.initState();
    Map<String, dynamic> args = Get.arguments ?? {};
    if (args.containsKey('examId')) examId = args['examId'];
    if (args.containsKey('subjectId')) subjectId = args['subjectId'];

    WidgetsBinding.instance.addPostFrameCallback((_) {
      _loadData();
    });
  }

  Future<void> _loadData() async {
    setState(() => isLoadingQuestions = true);
    
    // Fetch initial exam details to see currently selected questions
    ExamModel? exam = await _examController.getExamDetails(examId);
    
    if (exam != null && exam.questions != null) {
      for (var q in exam.questions!) {
        int m = q.pivotMarks ?? 1;
        selectedQuestionMarks[q.id] = TextEditingController(text: m.toString());
      }
    }

    await _fetchQuestions();
  }

  Future<void> _fetchQuestions() async {
    setState(() => isLoadingQuestions = true);
    var qs = await _examController.fetchAvailableQuestions(subjectId, type: selectedType, difficulty: selectedDifficulty);
    setState(() {
      availableQuestions = qs;
      isLoadingQuestions = false;
    });
  }

  void _saveSelection() async {
    List<Map<String, dynamic>> payload = [];
    selectedQuestionMarks.forEach((id, ctrl) {
      if (ctrl.text.trim().isNotEmpty) {
        payload.add({
          'id': id,
          'marks': double.tryParse(ctrl.text.trim()) ?? 1,
        });
      }
    });

    if (payload.isEmpty) {
      Get.snackbar('Notice', 'No questions selected');
      return;
    }

    bool success = await _examController.syncQuestions(examId, payload);
    if (success) {
      Get.back();
    }
  }

  @override
  void dispose() {
    selectedQuestionMarks.values.forEach((ctrl) => ctrl.dispose());
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Text('Select Questions', style: GoogleFonts.outfit(fontWeight: FontWeight.bold, color: Colors.black87)),
        backgroundColor: Colors.white,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black87),
      ),
      bottomNavigationBar: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.05), blurRadius: 10, offset: const Offset(0, -5))],
        ),
        child: ElevatedButton(
          onPressed: _saveSelection,
          style: ElevatedButton.styleFrom(
            backgroundColor: const Color(0xFF10B981),
            padding: const EdgeInsets.symmetric(vertical: 16),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          ),
          child: Text('Save Selected (${selectedQuestionMarks.length})', 
            style: GoogleFonts.outfit(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white)
          ),
        ),
      ),
      body: Column(
        children: [
          // Filters
          Container(
            color: Colors.white,
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            child: Row(
              children: [
                Expanded(
                  child: DropdownButtonFormField<String>(
                    decoration: InputDecoration(
                      contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                      labelText: 'Question Type',
                    ),
                    value: selectedType,
                    items: ['All', 'mcq', 'true_false', 'essay', 'fill_blank']
                        .map((t) => DropdownMenuItem(value: t, child: Text(t, style: GoogleFonts.outfit())))
                        .toList(),
                    onChanged: (val) {
                      if (val != null) {
                        setState(() => selectedType = val);
                        _fetchQuestions();
                      }
                    },
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: DropdownButtonFormField<String>(
                    decoration: InputDecoration(
                      contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                      labelText: 'Difficulty',
                    ),
                    value: selectedDifficulty,
                    items: ['All', 'easy', 'medium', 'hard']
                        .map((d) => DropdownMenuItem(value: d, child: Text(d.toUpperCase(), style: GoogleFonts.outfit())))
                        .toList(),
                    onChanged: (val) {
                      if (val != null) {
                        setState(() => selectedDifficulty = val);
                        _fetchQuestions();
                      }
                    },
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 8),
          
          Expanded(
            child: isLoadingQuestions 
                ? const Center(child: CircularProgressIndicator()) 
                : availableQuestions.isEmpty
                  ? Center(child: Text('No questions found.', style: GoogleFonts.outfit(color: Colors.grey)))
                  : ListView.builder(
                      padding: const EdgeInsets.all(16),
                      itemCount: availableQuestions.length,
                      itemBuilder: (context, index) {
                        final q = availableQuestions[index];
                        final isSelected = selectedQuestionMarks.containsKey(q.id);
                        
                        return Card(
                          margin: const EdgeInsets.only(bottom: 12),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                            side: BorderSide(color: isSelected ? const Color(0xFF6366F1) : Colors.transparent, width: 2),
                          ),
                          elevation: 0,
                          child: InkWell(
                            borderRadius: BorderRadius.circular(12),
                            onTap: () {
                              setState(() {
                                if (isSelected) {
                                  selectedQuestionMarks.remove(q.id);
                                } else {
                                  selectedQuestionMarks[q.id] = TextEditingController(text: '1');
                                }
                              });
                            },
                            child: Padding(
                              padding: const EdgeInsets.all(16.0),
                              child: Row(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Checkbox(
                                    value: isSelected,
                                    onChanged: (val) {
                                      setState(() {
                                        if (val == true) {
                                          selectedQuestionMarks[q.id] = TextEditingController(text: '1');
                                        } else {
                                          selectedQuestionMarks.remove(q.id);
                                        }
                                      });
                                    },
                                    activeColor: const Color(0xFF6366F1),
                                  ),
                                  Expanded(
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Text(q.text, style: GoogleFonts.outfit(fontWeight: FontWeight.w600, fontSize: 16)),
                                        const SizedBox(height: 8),
                                        Row(
                                          children: [
                                            Container(
                                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                              decoration: BoxDecoration(color: const Color(0xFFE2E8F0), borderRadius: BorderRadius.circular(6)),
                                              child: Text(q.type.toUpperCase(), style: GoogleFonts.outfit(fontSize: 10, fontWeight: FontWeight.bold)),
                                            ),
                                            const SizedBox(width: 8),
                                            Container(
                                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                              decoration: BoxDecoration(
                                                color: q.difficulty == 'easy' ? Colors.green[100] : (q.difficulty == 'hard' ? Colors.red[100] : Colors.orange[100]),
                                                borderRadius: BorderRadius.circular(6),
                                              ),
                                              child: Text(q.difficulty.toUpperCase(), 
                                                style: GoogleFonts.outfit(
                                                  fontSize: 10, 
                                                  fontWeight: FontWeight.bold,
                                                  color: q.difficulty == 'easy' ? Colors.green[800] : (q.difficulty == 'hard' ? Colors.red[800] : Colors.orange[800])
                                                )
                                              ),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ),
                                  ),
                                  if (isSelected) 
                                    SizedBox(
                                      width: 60,
                                      child: TextField(
                                        controller: selectedQuestionMarks[q.id],
                                        keyboardType: TextInputType.number,
                                        decoration: const InputDecoration(
                                          labelText: 'Marks',
                                          isDense: true,
                                          contentPadding: EdgeInsets.all(8),
                                        ),
                                        textAlign: TextAlign.center,
                                      ),
                                    )
                                ],
                              ),
                            ),
                          ),
                        );
                      },
                    ),
          )
        ],
      ),
    );
  }
}
