class PesananChef {
  List<Pesanana>? data;
  int? code;
  bool? status;

  PesananChef({this.data, this.code, this.status});

  factory PesananChef.fromJson(Map<String, dynamic> json) {
    return PesananChef(
      data: json['data'] != null
          ? List<Pesanana>.from(
              json['data'].map((x) => Pesanana.fromJson(x['transaksi'])))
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
  Transaksi? transaksi;

  Pesanana({this.transaksi});

  Pesanana.fromJson(Map<String, dynamic> json) {
    transaksi = Transaksi?.fromJson(json);
  }

  Map<String, dynamic> toJson() {
    return {'transaksi': transaksi?.toJson()};
  }
}

class Transaksi {
  String? id;
  int? total_price;
  int? total_pay;
  int? total_return;
  String? status_pesanan;
  String? waiter_id;
  String? customer_name;
  int? table_id;
  String? status;
  String? payment_type;
  String? created_at;
  String? updated_at;
  String? tanggal;
  String? jam;
  List<DetailTransaction>? detail_transaction;

  Transaksi({
    this.id,
    this.total_price,
    this.total_pay,
    this.total_return,
    this.status_pesanan,
    this.waiter_id,
    this.customer_name,
    this.table_id,
    this.status,
    this.payment_type,
    this.created_at,
    this.updated_at,
    this.tanggal,
    this.jam,
    this.detail_transaction,
  });

  factory Transaksi.fromJson(Map<String, dynamic> json) {
    return Transaksi(
      id: json['id'],
      total_price: json['total_price'],
      total_pay: json['total_pay'],
      total_return: json['total_return'],
      status_pesanan: json['status_pesanan'],
      waiter_id: json['waiter_id'],
      customer_name: json['customer_name'],
      table_id: json['table_id'],
      status: json['status'],
      payment_type: json['payment_type'],
      created_at: json['created_at'],
      updated_at: json['updated_at'],
      tanggal: json['tanggal'],
      jam: json['jam'],
      detail_transaction: json['detail_transaction'] != null
          ? List<DetailTransaction>.from(json['detail_transaction']
              .map((x) => DetailTransaction.fromJson(x)))
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = {};
    data['id'] = this.id;
    data['total_price'] = this.total_price;
    data['total_pay'] = this.total_pay;
    data['total_return'] = this.total_return;
    data['status_pesanan'] = this.status_pesanan;
    data['waiter_id'] = this.waiter_id;
    data['customer_name'] = this.customer_name;
    data['table_id'] = this.table_id;
    data['status'] = this.status;
    data['payment_type'] = this.payment_type;
    data['created_at'] = this.created_at;
    data['updated_at'] = this.updated_at;
    data['tanggal'] = this.tanggal;
    data['jam'] = this.jam;
    if (this.detail_transaction != null) {
      data['detail_transaction'] =
          this.detail_transaction!.map((v) => v.toJson()).toList();
    }
    return data;
  }
}

class DetailTransaction {
  String? id;
  String? menu_id;
  String? transaction_id;
  int? qty;
  int? additional_qty;
  int? sub_total;
  String? status;
  String? created_at;
  String? updated_at;
  String? name;
  String? category;
  int? price;
  String? picture;

  DetailTransaction({
    this.id,
    this.menu_id,
    this.transaction_id,
    this.qty,
    this.additional_qty,
    this.sub_total,
    this.status,
    this.created_at,
    this.updated_at,
    this.name,
    this.category,
    this.price,
    this.picture,
  });

  factory DetailTransaction.fromJson(Map<String, dynamic> json) {
    return DetailTransaction(
      id: json['id'],
      menu_id: json['menu_id'],
      transaction_id: json['transaction_id'],
      qty: json['qty'],
      additional_qty: json['additional_qty'],
      sub_total: json['sub_total'],
      status: json['status'],
      created_at: json['created_at'],
      updated_at: json['updated_at'],
      name: json['name'],
      category: json['category'],
      price: json['price'],
      picture: json['picture'],
    );
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = {};
    data['id'] = this.id;
    data['menu_id'] = this.menu_id;
    data['transaction_id'] = this.transaction_id;
    data['qty'] = this.qty;
    data['additional_qty'] = this.additional_qty;
    data['sub_total'] = this.sub_total;
    data['status'] = this.status;
    data['created_at'] = this.created_at;
    data['updated_at'] = this.updated_at;
    data['name'] = this.name;
    data['category'] = this.category;
    data['price'] = this.price;
    data['picture'] = this.picture;
    return data;
  }
}
