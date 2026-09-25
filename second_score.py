n = int(input('Введите n: '))

arr = sorted(
    set(
        map(int, input(f'Введите {n} чисел: ').split())
    )
)

print(arr[-2])
