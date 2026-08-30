import 'package:flutter/material.dart';

class EgresosScreen extends StatelessWidget {
  const EgresosScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final expenses = [
      {'title': 'Nomina', 'value': 'Q 8,500.00', 'date': '06 Ago'},
      {'title': 'Servicios', 'value': 'Q 2,300.00', 'date': '04 Ago'},
      {'title': 'Marketing', 'value': 'Q 1,450.00', 'date': '02 Ago'},
    ];

    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Card(
          color: const Color(0xFFDC2626),
          child: Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: const [
                Text(
                  'Egresos totales',
                  style: TextStyle(color: Colors.white70, fontSize: 14),
                ),
                SizedBox(height: 8),
                Text(
                  'Q 12,250.00',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 30,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 16),
        const Text(
          'Detalle',
          style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
        ),
        const SizedBox(height: 12),
        ...expenses.map(
          (expense) => Card(
            child: ListTile(
              leading: const CircleAvatar(
                backgroundColor: Color(0xFFDC2626),
                child: Icon(Icons.arrow_upward, color: Colors.white),
              ),
              title: Text(expense['title'] as String),
              subtitle: Text(expense['date'] as String),
              trailing: Text(
                expense['value'] as String,
                style: const TextStyle(
                  fontWeight: FontWeight.bold,
                  color: Color(0xFFDC2626),
                ),
              ),
            ),
          ),
        ),
      ],
    );
  }
}
