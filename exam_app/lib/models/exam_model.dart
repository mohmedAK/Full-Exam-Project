import 'subject_model.dart';
import 'question_model.dart';

class ExamModel {
  final int id;
  final String title;
  final int subjectId;
  final String? academicYear;
  final int? semester;
  final int? durationMinutes;
  final int? totalMarks;
  final String? instructions;
  final Subject? subject;
  final List<QuestionModel>? questions;
  final DateTime createdAt;

  ExamModel({
    required this.id,
    required this.title,
    required this.subjectId,
    this.academicYear,
    this.semester,
    this.durationMinutes,
    this.totalMarks,
    this.instructions,
    this.subject,
    this.questions,
    required this.createdAt,
  });

  factory ExamModel.fromJson(Map<String, dynamic> json) {
    int? safeInt(dynamic val) {
      if (val == null) return null;
      if (val is int) return val;
      if (val is double) return val.toInt();
      if (val is String) return double.tryParse(val)?.toInt();
      return null;
    }

    return ExamModel(
      id: safeInt(json['id']) ?? 0,
      title: json['title'],
      subjectId: safeInt(json['subject_id']) ?? 0,
      academicYear: json['academic_year'],
      semester: safeInt(json['semester']),
      durationMinutes: safeInt(json['duration_minutes']),
      totalMarks: safeInt(json['total_marks']),
      instructions: json['instructions'],
      subject: json['subject'] != null ? Subject.fromJson(json['subject']) : null,
      questions: json['questions'] != null 
          ? (json['questions'] as List).map((i) => QuestionModel.fromJson(i)).toList() 
          : null,
      createdAt: json['created_at'] != null ? DateTime.parse(json['created_at']) : DateTime.now(),
    );
  }
}
