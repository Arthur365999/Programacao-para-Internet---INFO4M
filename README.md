# Programacao-para-Internet---INFO4M

Atividade de Programação para Internet, o que eu entendi:

conexao.php:
É o responsável por fazer a conexão com o MySQL. Ele guarda as informações necessárias para acessar o banco e deixa essa conexão disponível para os outros arquivos.

index.php:
É onde o usuário coloca login e senha. O sistema verifica essas informações no banco. Se estiverem corretas, cria a sessão do usuário e permite o acesso à área privada.

logout.php:
Quando o usuário clica em sair, esse arquivo encerra a sessão, apaga as informações de autenticação e manda o usuário de volta para o login.

painel.php:
É a parte privada do sistema, o famoso dashboard/painel. Só pode ser acessada por quem está logado e pode mostrar informações, perfil e outras funções permitidas para aquele usuário.

protect.php:
Funciona como um porteiro. Antes de deixar alguém entrar no painel, verifica se a pessoa realmente está autenticada. Se não estiver logada, manda de volta para o login. Também pode cuidar de medidas extras de segurança da sessão.
