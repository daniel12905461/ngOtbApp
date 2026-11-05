import 'package:flutter/material.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'OTB',
      theme: ThemeData(colorSchemeSeed: Colors.blue),
      home: const Scaffold(
        body: Center(
          child: Text('Hola mundo'),
        ),
      ),
    );
  }
}
