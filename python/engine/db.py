import sqlite3

conn = sqlite3.connect('ai.db')
cursor = conn.cursor()

query = " Create Table If Not Exists sys_command (id INTEGER PRIMARY KEY, name VARCHAR(100), path VARCHAR(1000)) "
cursor.execute(query)

# query = "insert into sys_command values (null, 'vlc media player', 'C:\\Program Files (x86)\\VideoLAN\\VLC\\vlc.exe')"
# cursor.execute(query)
# conn.commit()

query = "create table if not exists web_command (id INTEGER PRIMARY KEY, name VARCHAR(100), url VARCHAR(1000))"
cursor.execute(query)

# query = "insert into web_command values (null, 'canva', 'https://www.canva.com/')"
query = "insert into web_command values (null, 'youtube', 'https://www.youtube.com/')"
cursor.execute(query)
conn.commit()