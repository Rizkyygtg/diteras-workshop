class PesananChef {
  List<Pesanana>? data;
  int? code;
  bool? status;

  PesananChef({this.data, this.code, this.status});

  factory PesananChef.fromJson(Map<String, dynamic> json) {
    return PesananChef(
      data: json['data'] != null
          ? List<Pesanana>.from(json['data'].map((x) => Pesanana.fromJson(x)))
          : null,
      code: json['code'],
      status: json['status'],
    );
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = {};
    if (this.data != null) {
      data['data'] = this.data!.map((v) => v.toJson()).toList();
    }
    data['code'] = this.code;
    data['status'] = this.status;
    return data;
  }
}

class Pesanana {
  String? status;
  Transaksi? transaksi;

  Pesanana({this.status, this.transaksi});

  factory Pesanana.fromJson(Map<String, dynamic> json) {
    return Pesanana(
      status: json['status'],
      transaksi: json['transaksi'] != null
          ? Transaksi.fromJson(json['transaksi'])
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = {};
    data['status'] = this.status;
    if (this.transaksi != null) {
      data['transaksi'] = this.transaksi!.toJson();
    }
    return data;
  }
}

class Transaksi {
  String? id;
  String? transactionId;
  String? menuId;
  int? subTotal;
  String? status;
  int? qty;
  String? name;
  int? price;
  String? category;
  int? number_table;
  String? customer_name;
  String? picture;
  String? tanggal;
  String? jam;

  Transaksi({
    this.id,
    this.transactionId,
    this.menuId,
    this.subTotal,
    this.status,
    this.qty,
    this.name,
    this.price,
    this.category,
    this.picture,
    this.number_table,
    this.customer_name,
    this.tanggal,
    this.jam,
  });

  factory Transaksi.fromJson(Map<String, dynamic> json) {
    return Transaksi(
      id: json['id'],
      transactionId: json['transaction_id'],
      menuId: json['menu_id'],
      subTotal: json['sub_total'],
      status: json['status'],
      qty: json['qty'],
      name: json['name'],
      price: json['price'],
      category: json['category'],
      picture: json['picture'],
      number_table: json['number_table'],
      customer_name: json['customer_name'],
      tanggal: json['tanggal'], // Set properti tanggal
      jam: json['jam'], // Set properti jam
    );
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = {};
    data['id'] = this.id;
    data['transaction_id'] = this.transactionId;
    data['menu_id'] = this.menuId;
    data['sub_total'] = this.subTotal;
    data['status'] = this.status;
    data['qty'] = this.qty;
    data['name'] = this.name;
    data['price'] = this.price;
    data['category'] = this.category;
    data['picture'] = this.picture;
    data['number_table'] = this.number_table;
    data['customer_name'] = this.customer_name;
    data['tanggal'] = this.tanggal; // Tambahkan properti tanggal
    data['jam'] = this.jam; // Tambahkan properti jam
    return data;
  }
}
