a = int(input('Введите a: '))
b = int(input('Введите b: '))

try:
    print(a // b)
    print(a / b)
except ZeroDivisionError:
    print("Деление на ноль")