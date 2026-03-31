class QuestionModel {
  final int id;
  final int? subjectId;
  final int? chapterId;
  final String type; // multiple_choice, true_false, essay
  final String text;
  final String difficulty;
  final List<QuestionOptionModel> options;
  final int? pivotMarks;

  QuestionModel({
    required this.id,
    this.subjectId,
    this.chapterId,
    required this.type,
    required this.text,
    required this.difficulty,
    required this.options,
    this.pivotMarks,
  });

  factory QuestionModel.fromJson(Map<String, dynamic> json) {
    var optionsList = json['options'] as List? ?? [];
    
    int? safeInt(dynamic val) {
      if (val == null) return null;
      if (val is int) return val;
      if (val is double) return val.toInt();
      if (val is String) return double.tryParse(val)?.toInt();
      return null;
    }

    int? pivotMarks;
    if (json['pivot'] != null && json['pivot']['marks'] != null) {
      pivotMarks = safeInt(json['pivot']['marks']);
    }

    return QuestionModel(
      id: safeInt(json['id']) ?? 0,
      subjectId: safeInt(json['subject_id']),
      chapterId: safeInt(json['chapter_id']),
      type: json['type'] ?? 'multiple_choice',
      text: json['text'] ?? '',
      difficulty: json['difficulty'] ?? 'medium',
      options: optionsList.map((o) => QuestionOptionModel.fromJson(o)).toList(),
      pivotMarks: pivotMarks,
    );
  }
}


class QuestionOptionModel {
  final int id;
  final String text;
  final bool isCorrect;

  QuestionOptionModel({required this.id, required this.text, required this.isCorrect});

  factory QuestionOptionModel.fromJson(Map<String, dynamic> json) {
    int? safeInt(dynamic val) {
      if (val == null) return null;
      if (val is int) return val;
      if (val is double) return val.toInt();
      if (val is String) return double.tryParse(val)?.toInt();
      return null;
    }
    return QuestionOptionModel(
      id: safeInt(json['id']) ?? 0,
      text: json['text'] ?? '',
      isCorrect: json['is_correct'] == 1 || json['is_correct'] == true,
    );
  }
}

