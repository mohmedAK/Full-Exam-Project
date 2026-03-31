class Subject {
  final int id;
  final String name;
  final String? code;
  final int? departmentId;
  final int? semester;
  final String? academicYear;

  Subject({
    required this.id,
    required this.name,
    this.code,
    this.departmentId,
    this.semester,
    this.academicYear,
  });

  factory Subject.fromJson(Map<String, dynamic> json) {
    return Subject(
      id: json['id'] is String ? int.parse(json['id']) : json['id'],
      name: json['name'],
      code: json['code'],
      departmentId: json['department_id'] is String ? int.parse(json['department_id']) : json['department_id'],
      semester: json['semester'] is String ? int.parse(json['semester']) : json['semester'],
      academicYear: json['academic_year'],
    );
  }

  Map<String, dynamic> toJson() => {
        'name': name,
        'code': code,
        'department_id': departmentId,
        'semester': semester,
        'academic_year': academicYear,
      };
}

class Chapter {
  final int id;
  final String name;
  final int subjectId;
  final int order;

  Chapter({required this.id, required this.name, required this.subjectId, required this.order});

  factory Chapter.fromJson(Map<String, dynamic> json) {
    return Chapter(
      id: json['id'] is String ? int.parse(json['id']) : json['id'],
      name: json['name'],
      subjectId: json['subject_id'] is String ? int.parse(json['subject_id']) : json['subject_id'],
      order: json['order'] is String ? int.parse(json['order']) : (json['order'] ?? 0),
    );
  }

  Map<String, dynamic> toJson() => {
        'name': name,
        'subject_id': subjectId,
        'order': order,
      };
}

