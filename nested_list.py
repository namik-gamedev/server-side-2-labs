n = int(input('Введите n: '))

records = []

for _ in range(n):
    name = input('Введите имя: ')
    score = float(input(f'Введите оценку ученика {name}: '))
    records.append([name, score])

m = sorted({x[1] for x in records})[1]
print(*sorted(x[0] for x in records if x[1] == m), sep='\n')