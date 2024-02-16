class Search {
  List<Datasearch>? data;
  int? code;
  bool? status;

  Search({this.data, this.code, this.status});

  Search.fromJson(Map<String, dynamic> json) {
    if (json['data'] != null) {
      data = <Datasearch>[];
      json['data'].forEach((v) {
        data?.add(Datasearch.fromJson(v));
      });
    }
    code = json['code'];
    status = json['status'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = {};

    if (this.data != null) {
      data['data'] = this.data?.map((v) => v.toJson()).toList();
    }
    data['code'] = this.code;
    data['status'] = this.status;

    return data;
  }
}

class Datasearch {
  String? idMenu;
  String? nama;
  int? harga;
  String? foto;
  String? statusStok;
  String? kategori;
  String? createdAt;
  String? updatedAt;

  Datasearch({
    this.idMenu,
    this.nama,
    this.harga,
    this.foto,
    this.statusStok,
    this.kategori,
    this.createdAt,
    this.updatedAt,
  });

  Datasearch.fromJson(Map<String, dynamic> json) {
    idMenu = json['id'];
    nama = json['name'];
    harga = json['price'];
    foto = json['picture'];
    statusStok = json['status'];
    kategori = json['category'];
    createdAt = json['created_at'];
    updatedAt = json['updated_at'];
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['idMenu'] = idMenu;
    data['nama'] = nama;
    data['harga'] = harga;
    data['foto'] = foto;
    data['status_stok'] = statusStok;
    data['kategori'] = kategori;
    data['created_at'] = createdAt;
    data['updated_at'] = updatedAt;
    return data;
  }
}
