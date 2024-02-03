class Pesanan {
  List<DataPesanan>? data;
  int? code;
  bool? status;

  Pesanan({this.data, this.code, this.status});

  Pesanan.fromJson(Map<String, dynamic> json) {
    if (json['data'] != null) {
      data = <DataPesanan>[];
      json['data'].forEach((v) {
        data?.add(DataPesanan.fromJson(v['transaksi']));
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

class DataPesanan {
  Transaksi? transaksi;

  DataPesanan({this.transaksi});

  DataPesanan.fromJson(Map<String, dynamic> json) {
    transaksi = Transaksi?.fromJson(json);
  }

  Map<String, dynamic> toJson() {
    return {'transaksi': transaksi?.toJson()};
  }
}

class Transaksi {
  String? id;
  int? totalPrice;
  int? totalPay;
  int? totalReturn;
  String? waiterId;
  String? customerName;
  String? tableId;
  String? status;
  String? createdAt;
  String? updatedAt;
  List<DetailTransaksi>? detailTransaction;

  Transaksi({
    this.id,
    this.totalPrice,
    this.totalPay,
    this.totalReturn,
    this.waiterId,
    this.customerName,
    this.tableId,
    this.status,
    this.createdAt,
    this.updatedAt,
    this.detailTransaction,
  });

  Transaksi.fromJson(Map<String, dynamic> json) {
    id = json['id'];
    totalPrice = json['total_price'];
    totalPay = json['total_pay'];
    totalReturn = json['total_return'];
    waiterId = json['waiter_id'];
    customerName = json['customer_name'];
    tableId = json['table_id'];
    status = json['status'];
    createdAt = json['created_at'];
    updatedAt = json['updated_at'];
    if (json['detail_transaction'] != null) {
      detailTransaction = <DetailTransaksi>[];
      json['detail_transaction'].forEach((v) {
        detailTransaction?.add(DetailTransaksi.fromJson(v));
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
    data['created_at'] = createdAt;
    data['updated_at'] = updatedAt;
    if (detailTransaction != null) {
      data['detail_transaction'] =
          detailTransaction?.map((v) => v.toJson()).toList();
    }
    return data;
  }
}

class DetailTransaksi {
  String? id;
  String? menuId;
  int? qTY;
  int? subTotal;
  String? status;
  String? createdAt;
  String? updatedAt;
  Menu? menu;

  DetailTransaksi({
    this.id,
    this.menuId,
    this.qTY,
    this.subTotal,
    this.status,
    this.createdAt,
    this.updatedAt,
    this.menu,
  });

  DetailTransaksi.fromJson(Map<String, dynamic> json) {
    id = json['id'];
    menuId = json['menu_id'];
    qTY = json['qty'];
    subTotal = json['sub_total'];
    status = json['status'];
    createdAt = json['created_at'];
    updatedAt = json['updated_at'];
    menu = json['menu'] != null ? Menu?.fromJson(json['menu']) : null;
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['id'] = id;
    data['menu_id'] = menuId;
    data['qty'] = qTY;
    data['sub_total'] = subTotal;
    data['status'] = status;
    data['created_at'] = createdAt;
    data['updated_at'] = updatedAt;
    if (menu != null) {
      data['menu'] = menu?.toJson();
    }
    return data;
  }
}

class Menu {
  String? id;
  String? name;
  String? category;
  String? status;
  int? price;
  String? picture;
  String? createdAt;
  String? updatedAt;

  Menu({
    this.id,
    this.name,
    this.category,
    this.status,
    this.price,
    this.picture,
    this.createdAt,
    this.updatedAt,
  });

  Menu.fromJson(Map<String, dynamic> json) {
    id = json['id'];
    name = json['name'];
    category = json['category'];
    status = json['status'];
    price = json['price'];
    picture = json['picture'];
    createdAt = json['created_at'];
    updatedAt = json['updated_at'];
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['id'] = id;
    data['name'] = name;
    data['category'] = category;
    data['status'] = status;
    data['price'] = price;
    data['picture'] = picture;
    data['created_at'] = createdAt;
    data['updated_at'] = updatedAt;
    return data;
  }
}
