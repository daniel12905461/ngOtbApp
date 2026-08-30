import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:ng_otb_app/main.dart';

void main() {
  testWidgets('app shows navigation tabs', (WidgetTester tester) async {
    await tester.pumpWidget(const MyApp());

    expect(find.text('Inicio'), findsWidgets);
    expect(find.byType(NavigationBar), findsOneWidget);

    await tester.tap(find.text('Egresos'));
    await tester.pumpAndSettle();

    expect(find.text('Egresos'), findsWidgets);
  });
}
