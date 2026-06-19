-- Opsional: samakan format kelas mahasiswa dengan jadwal (mis. PTI24A -> PTI 24 A)
UPDATE mahasiswa SET kelas = TRIM(REGEXP_REPLACE(kelas, '([A-Za-z]+)([0-9]+)([A-Za-z]+)', '\\1 \\2 \\3')) WHERE kelas REGEXP '^[A-Za-z]+[0-9]+[A-Za-z]+$';
