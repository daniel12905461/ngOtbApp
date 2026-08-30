import 'package:flutter/material.dart';

class InicioScreen extends StatelessWidget {
  const InicioScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final cards = [
      {
        'title': 'Ventas',
        'value': 'Q 24,500',
        'color': const Color(0xFF1E88E5),
      },
      {'title': 'Clientes', 'value': '184', 'color': const Color(0xFF43A047)},
      {'title': 'Pendientes', 'value': '12', 'color': const Color(0xFFF9A825)},
    ];

    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Card(
          color: const Color(0xFF0F766E),
          child: Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Bienvenido',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 18,
                    fontWeight: FontWeight.w500,
                  ),
                ),
                const SizedBox(height: 8),
                const Text(
                  'Resumen general de tu negocio',
                  style: TextStyle(color: Colors.white70, fontSize: 14),
                ),
                const SizedBox(height: 16),
                Row(
                  children: const [
                    Icon(Icons.trending_up, color: Colors.white),
                    SizedBox(width: 8),
                    Text(
                      '+18.4% este mes',
                      style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 16),
        GridView.count(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          crossAxisCount: 3,
          mainAxisSpacing: 12,
          crossAxisSpacing: 12,
          children: cards
              .map(
                (item) => Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: item['color'] as Color,
                    borderRadius: BorderRadius.circular(16),
                  ),
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Text(
                        item['title'] as String,
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 12,
                        ),
                        textAlign: TextAlign.center,
                      ),
                      const SizedBox(height: 8),
                      Text(
                        item['value'] as String,
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                        textAlign: TextAlign.center,
                      ),
                    ],
                  ),
                ),
              )
              .toList(),
        ),
        const SizedBox(height: 20),
        const Text(
          'Actividad reciente',
          style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
        ),
        const SizedBox(height: 12),
        ...List.generate(
          3,
          (index) => Card(
            child: ListTile(
              leading: CircleAvatar(
                backgroundColor: [
                  const Color(0xFF1E88E5),
                  const Color(0xFF43A047),
                  const Color(0xFFF9A825),
                ][index],
                child: const Icon(
                  Icons.notifications_none,
                  color: Colors.white,
                ),
              ),
              title: Text(
                ['Pago recibido', 'Nueva reunión', 'Cobro programado'][index],
              ),
              subtitle: Text(
                ['Hace 10 minutos', 'Hace 1 hora', 'Mañana'][index],
              ),
            ),
          ),
        ),
      ],
    );
  }
}
