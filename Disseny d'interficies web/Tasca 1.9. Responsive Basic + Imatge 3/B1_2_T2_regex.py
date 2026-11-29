import re


def titol(n, text):
    print(f"\n--- Exercici {n}: {text}")

line1 = 'start address: 0xA0, func1 address: 0xC0'
line2 = 'end address: 0xFF, func2 address: 0xB0'
r = [bool(re.search(r'0xB0', s)) for s in (line1, line2)]
print(f"Exercici 1: {r}")

ip = 'They ate 5 apples and 5 oranges'
r = re.sub(r'5', 'cinc', ip)
print(f"Exercici 2: {r}")

r = re.sub(r'5', 'cinc', ip, count=1)
print(f"Exercici 3: {r}")

items = ['goal', 'new', 'user', 'sit', 'eat', 'dinner']
r = [w for w in items if not re.search(r'e', w)]
print(f"Exercici 4: {r}")

ip = 'This note should not be NoTeD'
r = re.sub(r'note', 'X', ip, flags=re.I)
print(f"Exercici 5: {r}")

para = """good start
Start working on that
project you always wanted
stars are shining brightly
hi there
start and try to
finish the book
bye"""
r = re.findall(r'^(?!start).*$', para, flags=re.M | re.I)
print(f"Exercici 6:")
print("\n".join(r))

items = ['goal', 'new', 'user', 'sit', 'eat', 'dinner']
r = [w for w in items if re.search(r'e.*n|n.*e', w)]
print(f"Exercici 7: {r}")

lines = ['be nice', '"best!"', 'better?', 'oh no\nbear spotted']
r = [bool(re.search(r'^be', s)) for s in lines]
print(f"Exercici 8: {r}")

ex1 = 'The quick brown fox jumped over the lazy dog'
r = re.findall(r'\b\w{3}\b', ex1)
print(f"Exercici 9: {r}")

ex2 = 'A1B2C3D4E5F6G7H8I9J10'
r = re.sub(r'\d+', '', ex2)
print(f"Exercici 10: {r}")

ex3 = 'The salad costs 9,99€'
r = re.search(r'\d+[.,]?\d*[€$£¥]', ex3).group()
print(f"Exercici 11: {r}")

ex4 = 'Contact customer support on 0800 300 500'
r = re.search(r'\d{4}\s\d{3}\s\d{3}', ex4).group()
print(f"Exercici 12: {r}")

