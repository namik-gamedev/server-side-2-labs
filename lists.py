arr = []

n = int(input('Введите n: '))

for _ in range(n):
    # упаковка аргументов в список args
    command, *args = input().split()
    if command == 'print':
        print(arr)
    else:
        # распаковка аргументов в вызов метода массива
        getattr(arr, command)(*map(int, args))