class NoMeja {
  List<Meja>? data;
  int? code;
  bool? status;

  NoMeja({this.data, this.code, this.status});

  factory NoMeja.fromJson(Map<String, dynamic> json) {
    return NoMeja(
      data: (json['data'] as List).map((item) => Meja.fromJson(item)).toList(),
      code: json['code'],
      status: json['status'],
    );
  }
}

class Meja {
  String? id;
  int? numberTable;
  String? createdAt;
  String? updatedAt;

  Meja({this.id, this.numberTable, this.createdAt, this.updatedAt});

  factory Meja.fromJson(Map<String, dynamic> json) {
    return Meja(
      id: json['id'],
      numberTable: json['number_table'],
      createdAt: json['created_at'],
      updatedAt: json['updated_at'],
    );
  }
}
