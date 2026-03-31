import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../controllers/exam_controller.dart';
import '../../controllers/subject_controller.dart';
import '../../models/exam_model.dart';

class ExamFormScreen extends StatefulWidget {
  final ExamModel? exam;

  const ExamFormScreen({super.key, this.exam});

  @override
  State<ExamFormScreen> createState() => _ExamFormScreenState();
}

class _ExamFormScreenState extends State<ExamFormScreen> {
  final _formKey = GlobalKey<FormState>();
  final _titleController = TextEditingController();
  final _academicYearController = TextEditingController();
  final _semesterController = TextEditingController();
  final _durationController = TextEditingController();
  final _marksController = TextEditingController();
  final _instructionsController = TextEditingController();

  int? _selectedSubjectId;
  final ExamController _examController = Get.find<ExamController>();
  final SubjectController _subjectController = Get.find<SubjectController>();

  @override
  void initState() {
    super.initState();
    if (widget.exam != null) {
      _titleController.text = widget.exam!.title;
      _academicYearController.text = widget.exam!.academicYear ?? '';
      _semesterController.text = widget.exam!.semester?.toString() ?? '';
      _durationController.text = widget.exam!.durationMinutes?.toString() ?? '';
      _marksController.text = widget.exam!.totalMarks?.toString() ?? '';
      _instructionsController.text = widget.exam!.instructions ?? '';
      _selectedSubjectId = widget.exam!.subjectId;
    }
    
    // Ensure subjects are loaded so teacher can select
    if (_subjectController.subjects.isEmpty) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        _subjectController.fetchSubjects();
      });
    }
  }

  @override
  void dispose() {
    _titleController.dispose();
    _academicYearController.dispose();
    _semesterController.dispose();
    _durationController.dispose();
    _marksController.dispose();
    _instructionsController.dispose();
    super.dispose();
  }

  void _saveExam() async {
    if (_formKey.currentState!.validate()) {
      Map<String, dynamic> payload = {
        'title': _titleController.text.trim(),
        'subject_id': _selectedSubjectId,
        'academic_year': _academicYearController.text.isNotEmpty ? _academicYearController.text : null,
        'semester': _semesterController.text.isNotEmpty ? int.tryParse(_semesterController.text) : null,
        'duration_minutes': _durationController.text.isNotEmpty ? int.tryParse(_durationController.text) : null,
        'total_marks': _marksController.text.isNotEmpty ? int.tryParse(_marksController.text) : null,
        'instructions': _instructionsController.text.isNotEmpty ? _instructionsController.text : null,
      };

      bool success;
      if (widget.exam == null) {
        success = await _examController.storeExam(payload);
      } else {
        success = await _examController.updateExam(widget.exam!.id, payload);
      }

      if (success) {
        Get.back(result: true);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Text(widget.exam == null ? 'Create Exam' : 'Edit Exam', 
          style: GoogleFonts.outfit(fontWeight: FontWeight.bold, color: Colors.black87)
        ),
        backgroundColor: Colors.white,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black87),
        actions: [
          if (widget.exam != null)
            IconButton(
              icon: const Icon(Icons.delete, color: Colors.redAccent),
              onPressed: () => _confirmDelete(),
            )
        ],
      ),
      body: Obx(() {
        if (_examController.isLoading.value) {
          return const Center(child: CircularProgressIndicator());
        }
        return Padding(
          padding: const EdgeInsets.all(16.0),
          child: Form(
            key: _formKey,
            child: ListView(
              children: [
                _buildCard(
                  title: 'Basic Information',
                  children: [
                    _buildTextField(
                      controller: _titleController,
                      label: 'Exam Title',
                      icon: Icons.title,
                      validator: (val) => val == null || val.isEmpty ? 'Title is required' : null,
                    ),
                    const SizedBox(height: 16),
                    _buildSubjectDropdown(),
                  ],
                ),
                const SizedBox(height: 16),
                _buildCard(
                  title: 'Academic Details',
                  children: [
                    Row(
                      children: [
                        Expanded(child: _buildTextField(
                          controller: _academicYearController,
                          label: 'Academic Year',
                          icon: Icons.calendar_today,
                          hint: 'e.g. 2025-2026',
                        )),
                        const SizedBox(width: 16),
                        Expanded(child: _buildTextField(
                          controller: _semesterController,
                          label: 'Semester',
                          icon: Icons.filter_1,
                          keyboardType: TextInputType.number,
                        )),
                      ],
                    ),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Expanded(child: _buildTextField(
                          controller: _durationController,
                          label: 'Duration (Min)',
                          icon: Icons.timer,
                          keyboardType: TextInputType.number,
                        )),
                        const SizedBox(width: 16),
                        Expanded(child: _buildTextField(
                          controller: _marksController,
                          label: 'Total Marks',
                          icon: Icons.score,
                          keyboardType: TextInputType.number,
                        )),
                      ],
                    ),
                  ],
                ),
                const SizedBox(height: 16),
                _buildCard(
                  title: 'Instructions',
                  children: [
                    _buildTextField(
                      controller: _instructionsController,
                      label: 'Student Instructions',
                      icon: Icons.info_outline,
                      maxLines: 4,
                      hint: 'Enter instructions for students...',
                    ),
                  ],
                ),
                const SizedBox(height: 32),
                ElevatedButton(
                  onPressed: _saveExam,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF6366F1),
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                  child: Text(
                    widget.exam == null ? 'Create Exam' : 'Save Changes',
                    style: GoogleFonts.outfit(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                  ),
                ),
                const SizedBox(height: 40),
              ],
            ),
          ),
        );
      }),
    );
  }

  Widget _buildSubjectDropdown() {
    return DropdownButtonFormField<int>(
      decoration: InputDecoration(
        labelText: 'Subject',
        prefixIcon: const Icon(Icons.book, color: Color(0xFF94A3B8)),
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
        filled: true,
        fillColor: Colors.white,
      ),
      value: _selectedSubjectId,
      items: _subjectController.subjects.map((s) {
        return DropdownMenuItem<int>(
          value: s.id,
          child: Text(s.name, style: GoogleFonts.outfit()),
        );
      }).toList(),
      onChanged: (val) {
        setState(() {
          _selectedSubjectId = val;
        });
      },
      validator: (val) => val == null ? 'Please select a subject' : null,
    );
  }

  Widget _buildCard({required String title, required List<Widget> children}) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: const [BoxShadow(color: Color(0x0D000000), blurRadius: 10)],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(title, style: GoogleFonts.outfit(fontSize: 18, fontWeight: FontWeight.bold, color: const Color(0xFF1E293B))),
          const SizedBox(height: 16),
          ...children,
        ],
      ),
    );
  }

  Widget _buildTextField({
    required TextEditingController controller,
    required String label,
    required IconData icon,
    int maxLines = 1,
    TextInputType? keyboardType,
    String? hint,
    String? Function(String?)? validator,
  }) {
    return TextFormField(
      controller: controller,
      maxLines: maxLines,
      keyboardType: keyboardType,
      validator: validator,
      decoration: InputDecoration(
        labelText: label,
        hintText: hint,
        prefixIcon: Icon(icon, color: const Color(0xFF94A3B8)),
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
        filled: true,
        fillColor: Colors.white,
      ),
    );
  }

  void _confirmDelete() {
    Get.defaultDialog(
      title: 'Delete Exam',
      middleText: 'Are you sure you want to delete this exam?',
      textConfirm: 'Delete',
      textCancel: 'Cancel',
      confirmTextColor: Colors.white,
      buttonColor: Colors.redAccent,
      onConfirm: () async {
        Get.back();
        bool success = await _examController.deleteExam(widget.exam!.id);
        if (success) {
          Get.back(result: true); // go back to list
        }
      },
    );
  }
}
