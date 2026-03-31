import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../controllers/subject_controller.dart';
import '../../models/subject_model.dart';

class SubjectFormScreen extends StatefulWidget {
  const SubjectFormScreen({super.key});

  @override
  State<SubjectFormScreen> createState() => _SubjectFormScreenState();
}

class _SubjectFormScreenState extends State<SubjectFormScreen> {
  final SubjectController controller = Get.find<SubjectController>();
  final Subject? subject = Get.arguments;

  final _formKey = GlobalKey<FormState>();
  late TextEditingController nameController;
  late TextEditingController codeController;
  late TextEditingController yearController;
  int? selectedSemester;

  @override
  void initState() {
    super.initState();
    nameController = TextEditingController(text: subject?.name ?? '');
    codeController = TextEditingController(text: subject?.code ?? '');
    yearController = TextEditingController(
      text: subject?.academicYear ?? '2025-2026',
    );
    selectedSemester = subject?.semester ?? 1;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: Text(
          subject == null ? 'New Subject' : 'Edit Subject',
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
              _buildLabel('Subject Name'),
              TextFormField(
                controller: nameController,
                decoration: _buildInputDecoration('Enter subject name'),
                validator: (val) => val!.isEmpty ? 'Required' : null,
              ),
              const SizedBox(height: 20),
              _buildLabel('Subject Code'),
              TextFormField(
                controller: codeController,
                decoration: _buildInputDecoration('e.g. CS101'),
                validator: (val) => val!.isEmpty ? 'Required' : null,
              ),
              const SizedBox(height: 20),
              Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        _buildLabel('Semester'),
                        DropdownButtonFormField<int>(
                          initialValue: selectedSemester,
                          decoration: _buildInputDecoration(''),
                          items: [1, 2, 3]
                              .map(
                                (s) => DropdownMenuItem(
                                  value: s,
                                  child: Text('Semester $s'),
                                ),
                              )
                              .toList(),
                          onChanged: (val) =>
                              setState(() => selectedSemester = val),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        _buildLabel('Academic Year'),
                        TextFormField(
                          controller: yearController,
                          decoration: _buildInputDecoration('e.g. 2025-2026'),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 40),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _save,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF6366F1),
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                  child: Text(
                    'Save Subject',
                    style: GoogleFonts.outfit(
                      fontSize: 18,
                      color: Colors.white,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ),
              if (subject != null) ...[
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: TextButton(
                    onPressed: _delete,
                    child: Text(
                      'Delete Subject',
                      style: GoogleFonts.outfit(color: Colors.redAccent),
                    ),
                  ),
                ),
              ],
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
      final data = {
        'name': nameController.text,
        'code': codeController.text,
        'semester': selectedSemester,
        'academic_year': yearController.text,
        'department_id':
            1, // Defaulting for demo, in real app get from user profile
      };

      bool success;
      if (subject == null) {
        success = await controller.createSubject(data);
      } else {
        success = await controller.updateSubject(subject!.id, data);
      }

      if (success) {
        Get.back();
        Get.snackbar('Success', 'Subject saved successfully');
      }
    }
  }

  void _delete() async {
    if (await controller.deleteSubject(subject!.id)) {
      Get.back();
      Get.snackbar('Success', 'Subject deleted');
    }
  }
}
