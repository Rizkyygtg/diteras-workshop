import 'package:get/get.dart';

import 'package:dikasir/app/modules/customerOrders/bindings/customer_orders_binding.dart';
import 'package:dikasir/app/modules/customerOrders/views/customer_orders_view.dart';
import 'package:dikasir/app/modules/detail/bindings/detail_binding.dart';
import 'package:dikasir/app/modules/detail/views/detail_view.dart';
import 'package:dikasir/app/modules/home/bindings/home_binding.dart';
import 'package:dikasir/app/modules/home/views/home_view.dart';
import 'package:dikasir/app/modules/login/bindings/login_binding.dart';
import 'package:dikasir/app/modules/login/views/login_view.dart';
import 'package:dikasir/app/modules/navigation/bindings/navigation_binding.dart';
import 'package:dikasir/app/modules/navigation/views/navigation_view.dart';

part 'app_routes.dart';

class AppPages {
  AppPages._();

  static const INITIAL = Routes.LOGIN;

  static final routes = [
    GetPage(
      name: _Paths.HOME,
      page: () => HomeView(),
      binding: HomeBinding(),
    ),
    GetPage(
      name: _Paths.LOGIN,
      page: () => LoginView(),
      binding: LoginBinding(),
    ),
    GetPage(
      name: _Paths.DETAIL,
      page: () => DetailView(),
      binding: DetailBinding(),
    ),
    GetPage(
      name: _Paths.NAVIGATION,
      page: () => NavigationView(),
      binding: NavigationBinding(),
    ),
    GetPage(
      name: _Paths.CUSTOMER_ORDERS,
      page: () => CustomerOrdersView(),
      binding: CustomerOrdersBinding(),
    ),
  ];
}
