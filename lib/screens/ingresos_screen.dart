import 'package:flutter/material.dart';

class IngresosScreen extends StatelessWidget {
  const IngresosScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final incomes = [
      {'title': 'Venta mensual', 'value': 'Q 18,200.00', 'date': '05 Ago'},
      {'title': 'Servicio extra', 'value': 'Q 2,450.00', 'date': '03 Ago'},
      {'title': 'Membresía', 'value': 'Q 1,800.00', 'date': '01 Ago'},
    ];

    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Card(
          color: const Color(0xFF16A34A),
          child: Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: const [
                Text(
                  'Ingresos totales',
                  style: TextStyle(color: Colors.white70, fontSize: 14),
                ),
                SizedBox(height: 8),
                Text(
                  'Q 22,450.00',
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
        ...incomes.map(
          (income) => Card(
            child: ListTile(
              leading: const CircleAvatar(
                backgroundColor: Color(0xFF16A34A),
                child: Icon(Icons.arrow_downward, color: Colors.white),
              ),
              title: Text(income['title'] as String),
              subtitle: Text(income['date'] as String),
              trailing: Text(
                income['value'] as String,
                style: const TextStyle(
                  fontWeight: FontWeight.bold,
                  color: Color(0xFF16A34A),
                ),
              ),
            ),
          ),
        ),
      ],
    );
  }
}
