// ignore_for_file: unused_import, non_constant_identifier_names

import 'dart:convert';
import 'package:dikasir/app/data/models/noMeja_model.dart';
import 'package:dikasir/app/data/providers/services.dart';
import 'package:get/get.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/penjualan_model.dart';
import '../models/pesanan_model.dart';
import '../models/search_model.dart';

class MenuProvider extends GetxController {
  Future<Search> searchSemua(String keyword) async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    String? token = prefs.getString('token');

    final response = await http.get(
      Uri.parse(Api.semua + keyword), // Sesuaikan URL pencarian dengan API Anda
      headers: {
        'Authorization': 'Bearer $token',
      },
    );

    if (response.statusCode == 200) {
      print(response.body);
      return Search.fromJson(jsonDecode(response.body));
    } else {
      throw Exception('Gagal melakukan pencarian');
    }
  }

  Future<Search> searchMakanan(String keyword) async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    String? token = prefs.getString('token');
    final response = await http.get(
      Uri.parse(Api.makanan + keyword),
      headers: {
        'Authorization':
            'Bearer $token', // Gantilah [TOKEN] dengan token yang sesuai
      },
    );

    if (response.statusCode == 200) {
      return Search.fromJson(jsonDecode(response.body));
    } else {
      throw Exception('Gagal memuat data');
    }
  }

  Future<Search> searchMinuman(String keyword) async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    String? token = prefs.getString('token');
    final response = await http.get(
      Uri.parse(Api.minuman + keyword),
      headers: {
        'Authorization':
            'Bearer $token', // Gantilah [TOKEN] dengan token yang sesuai
      },
    );

    if (response.statusCode == 200) {
      return Search.fromJson(jsonDecode(response.body));
    } else {
      throw Exception('Gagal memuat data');
    }
  }

  Future<NoMeja> getDataNoMeja() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    String? token = prefs.getString('token');
    final response = await http.get(
      Uri.parse(Api.noMeja),
      headers: {
        'Authorization':
            'Bearer $token', // Gantilah [TOKEN] dengan token yang sesuai
      },
    );
    print(response.body);
    if (response.statusCode == 200) {
      return NoMeja.fromJson(jsonDecode(response.body));
    } else {
      throw Exception('Gagal memuat data');
    }
  }

  Future<http.Response> postOrder(
    Map<String, dynamic> detailOrderan,
    List<DetailTransaksiResponse> transaksi,
  ) async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    String? token = prefs.getString('token');
    var url = Uri.parse(Api.transaksi); // Pastikan ini adalah URL yang benar

    var headers = {
      'Content-Type': 'application/json',
      'Authorization': 'Bearer $token',
    };

    if (detailOrderan['id'] != null) {
      List<Map<String, dynamic>> orderanData = transaksi.map((item) {
        // final int quantity = itemQuantities[item.idMenu!] ?? 1;
        // final num totalPrice = (item.harga! * quantity) - 0;
        return {
          "id": item.id.toString(),
          "transaction_id": item.transactionId.toString(),
          "menu_id": item.menuId,
          "qty": item.qty,
          "sub_total": item.subTotal,
          "additional_qty": item.additional_qty,
        };
      }).toList();

      Map<String, dynamic> body = {
        "detail_orderan": detailOrderan,
        "orderan": orderanData,
      };

      var response = await http.post(
        url,
        headers: headers,
        body: json.encode(body),
      );

      if (response.statusCode != 200) {
        // Jika status code bukan 200, cetak body untuk debugging
        print('Request failed with status: ${response.statusCode}.');
        print('Response body: ${response.body}');
      }

      return response;
    } else {
      List<Map<String, dynamic>> orderanData = transaksi.map((item) {
        // final int quantity = itemQuantities[item.idMenu!] ?? 1;
        // final num totalPrice = (item.harga! * quantity) - 0;
        return {
          "id": null,
          "transaction_id": null,
          "menu_id": item.menuId,
          "qty": item.qty,
          "sub_total": item.subTotal,
          "status": "Waiting_for_cooking",
        };
      }).toList();

      Map<String, dynamic> body = {
        "detail_orderan": detailOrderan,
        "orderan": orderanData,
      };

      var response = await http.post(
        url,
        headers: headers,
        body: json.encode(body),
      );

      if (response.statusCode != 200) {
        // Jika status code bukan 200, cetak body untuk debugging
        print('Request failed with status: ${response.statusCode}.');
        print('Response body: ${response.body}');
      }

      return response;
    }
  }
}
