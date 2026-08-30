import 'package:flutter/material.dart';

class ReunionesScreen extends StatefulWidget {
  const ReunionesScreen({super.key});

  @override
  State<ReunionesScreen> createState() => _ReunionesScreenState();
}

class _ReunionesScreenState extends State<ReunionesScreen> {
  final List<Map<String, String>> _meetings = [
    {
      'title': 'Revisión de presupuesto',
      'date': 'Lun 15:00',
      'person': 'Lucía',
    },
    {
      'title': 'Seguimiento de proyecto',
      'date': 'Mar 09:30',
      'person': 'Carlos',
    },
    {'title': 'Cierre de contrato', 'date': 'Mié 12:00', 'person': 'Ana'},
    {'title': 'Cierre de contrato', 'date': 'Mié 12:00', 'person': 'Ana'},
    {'title': 'Cierre de contrato', 'date': 'Mié 12:00', 'person': 'Ana'},
    {'title': 'Cierre de contrato', 'date': 'Mié 12:00', 'person': 'Ana'},
    {'title': 'Cierre de contrato', 'date': 'Mié 12:00', 'person': 'Ana'},
  ];

  void _showMeetingDialog({Map<String, String>? meeting, int? index}) {
    final titleController = TextEditingController(
      text: meeting?['title'] ?? '',
    );
    final dateController = TextEditingController(text: meeting?['date'] ?? '');
    final personController = TextEditingController(
      text: meeting?['person'] ?? '',
    );

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text(meeting == null ? 'Nueva reunión' : 'Editar reunión'),
          content: SizedBox(
            width: 400,
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(
                  controller: titleController,
                  decoration: const InputDecoration(labelText: 'Título'),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: dateController,
                  decoration: const InputDecoration(labelText: 'Fecha y hora'),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: personController,
                  decoration: const InputDecoration(labelText: 'Persona'),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(context),
              child: const Text('Cancelar'),
            ),
            FilledButton(
              onPressed: () {
                final newMeeting = {
                  'title': titleController.text.trim(),
                  'date': dateController.text.trim(),
                  'person': personController.text.trim(),
                };

                if (newMeeting['title']!.isEmpty ||
                    newMeeting['date']!.isEmpty ||
                    newMeeting['person']!.isEmpty) {
                  return;
                }

                setState(() {
                  if (meeting == null) {
                    _meetings.add(newMeeting);
                  } else {
                    _meetings[index!] = newMeeting;
                  }
                });

                Navigator.pop(context);
              },
              child: Text(meeting == null ? 'Guardar' : 'Actualizar'),
            ),
          ],
        );
      },
    );
  }

  void _deleteMeeting(int index) {
    setState(() {
      _meetings.removeAt(index);
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showMeetingDialog(),
        backgroundColor: const Color(0xFF2563EB),
        child: const Icon(Icons.add),
      ),
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Agenda de reuniones',
                    style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                  ),
                  IconButton(
                    onPressed: () => _showMeetingDialog(),
                    icon: const Icon(Icons.add_circle_outline),
                    color: const Color(0xFF2563EB),
                  ),
                ],
              ),
              const SizedBox(height: 16),
              Expanded(
                child: ListView.builder(
                  itemCount: _meetings.length,
                  itemBuilder: (context, index) {
                    final meeting = _meetings[index];
                    return Card(
                      margin: const EdgeInsets.only(bottom: 12),
                      child: ListTile(
                        leading: CircleAvatar(
                          backgroundColor: const Color(0xFF7C3AED),
                          child: const Icon(
                            Icons.calendar_month,
                            color: Colors.white,
                          ),
                        ),
                        title: Text(meeting['title'] ?? ''),
                        subtitle: Text(
                          '${meeting['person']} • ${meeting['date']}',
                        ),
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            IconButton(
                              icon: const Icon(Icons.edit, color: Colors.blue),
                              onPressed: () => _showMeetingDialog(
                                meeting: meeting,
                                index: index,
                              ),
                            ),
                            IconButton(
                              icon: const Icon(Icons.delete, color: Colors.red),
                              onPressed: () => _deleteMeeting(index),
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
