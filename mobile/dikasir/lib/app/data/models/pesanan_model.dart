class Pesanan {
  List<DataResponse>? data;
  int? code;
  bool? status;

  Pesanan({this.data, this.code, this.status});

  Pesanan.fromJson(Map<String, dynamic> json) {
    if (json['data'] != null) {
      data = <DataResponse>[];
      json['data'].forEach((v) {
        data?.add(DataResponse.fromJson(v['transaksi']));
      });
    }
    code = json['code'];
    status = json['status'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = {};

    if (this.data != null) {
      data['data'] = this.data?.map((v) => {'transaksi': v.toJson()}).toList();
    }
    data['code'] = this.code;
    data['status'] = this.status;

    return data;
  }
}

class DataResponse {
  TransaksiResponse? transaksi;

  DataResponse({this.transaksi});

  DataResponse.fromJson(Map<String, dynamic> json) {
    transaksi = TransaksiResponse?.fromJson(json);
  }

  Map<String, dynamic> toJson() {
    return {'transaksi': transaksi?.toJson()};
  }
}

class TransaksiResponse {
  String? id;
  int? totalPrice;
  int? totalPay;
  int? totalReturn;
  String? waiterId;
  String? customerName;
  int? tableId;
  String? status;
  String? paymentType;
  String? createdAt;
  String? updatedAt;
  List<DetailTransaksiResponse>? detailTransaction;

  TransaksiResponse({
    this.id,
    this.totalPrice,
    this.totalPay,
    this.totalReturn,
    this.waiterId,
    this.customerName,
    this.tableId,
    this.status,
    this.paymentType,
    this.createdAt,
    this.updatedAt,
    this.detailTransaction,
  });

  TransaksiResponse.fromJson(Map<String, dynamic> json) {
    id = json['id'];
    totalPrice = json['total_price'];
    totalPay = json['total_pay'];
    totalReturn = json['total_return'];
    waiterId = json['waiter_id'];
    customerName = json['customer_name'];
    tableId = json['table_id'];
    status = json['status'];
    paymentType = json['payment_type'];
    createdAt = json['created_at'];
    updatedAt = json['updated_at'];
    if (json['detail_transaction'] != null) {
      detailTransaction = <DetailTransaksiResponse>[];
      json['detail_transaction'].forEach((v) {
        detailTransaction?.add(DetailTransaksiResponse.fromJson(v));
      });
    }
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['id'] = id;
    data['total_price'] = totalPrice;
    data['total_pay'] = totalPay;
    data['total_return'] = totalReturn;
    data['waiter_id'] = waiterId;
    data['customer_name'] = customerName;
    data['table_id'] = tableId;
    data['status'] = status;
    data['payment_type'] = paymentType;
    data['created_at'] = createdAt;
    data['updated_at'] = updatedAt;
    if (detailTransaction != null) {
      data['detail_transaction'] =
          detailTransaction?.map((v) => v.toJson()).toList();
    }
    return data;
  }
}

class DetailTransaksiResponse {
  String? id;
  String? menuId;
  String? transactionId;
  int? qty;
  int? additional_qty;
  int? subTotal;
  String? status;
  String? createdAt;
  String? updatedAt;
  String? name;
  String? category;
  int? price;
  String? picture;

  DetailTransaksiResponse({
    this.id,
    this.menuId,
    this.transactionId,
    this.qty,
    this.additional_qty,
    this.subTotal,
    this.status,
    this.createdAt,
    this.updatedAt,
    this.name,
    this.category,
    this.price,
    this.picture,
  });

  DetailTransaksiResponse.fromJson(Map<String, dynamic> json) {
    id = json['id'];
    menuId = json['menu_id'];
    transactionId = json['transaction_id'];
    qty = json['qty'];
    additional_qty = json['additional_qty'];
    subTotal = json['sub_total'];
    status = json['status'];
    createdAt = json['created_at'];
    updatedAt = json['updated_at'];
    name = json['name'];
    category = json['category'];
    price = json['price'];
    picture = json['picture'];
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['id'] = id;
    data['menu_id'] = menuId;
    data['transaction_id'] = transactionId;
    data['qty'] = qty;
    data['additional_qty'] = additional_qty;
    data['sub_total'] = subTotal;
    data['status'] = status;
    data['created_at'] = createdAt;
    data['updated_at'] = updatedAt;
    data['name'] = name;
    data['category'] = category;
    data['price'] = price;
    data['picture'] = picture;
    return data;
  }
}
