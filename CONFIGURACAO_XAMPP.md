# Configuração XAMPP para Multi-Tenancy

## Problema
O sistema multi-tenant usa subdomains (ex: `clinica.localhost`), mas o XAMPP não reconhece automaticamente.

## Solução - 3 Passos

### **Passo 1: Configurar Virtual Host no Apache**

1. Abra o arquivo de Virtual Hosts do Apache:
   ```
   C:\xampp\apache\conf\extra\httpd-vhosts.conf
   ```

2. Adicione no FINAL do arquivo:
   ```apache
   # NeuroRastro - Multi-Tenant
   <VirtualHost *:80>
       ServerName neurorastro.test
       ServerAlias *.neurorastro.test
       DocumentRoot "C:/xampp/htdocs/neuro-rastro/public"

       <Directory "C:/xampp/htdocs/neuro-rastro/public">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

3. Salve o arquivo

### **Passo 2: Configurar arquivo hosts do Windows**

1. Abra o Bloco de Notas **como Administrador** (botão direito → Executar como administrador)

2. Abra o arquivo:
   ```
   C:\Windows\System32\drivers\etc\hosts
   ```

3. Adicione no final do arquivo:
   ```
   127.0.0.1    neurorastro.test
   127.0.0.1    clinica-teste.neurorastro.test
   ```

4. Salve o arquivo

**IMPORTANTE**: Sempre que criar um novo tenant, adicione uma linha:
```
127.0.0.1    nome-do-tenant.neurorastro.test
```

### **Passo 3: Habilitar mod_rewrite no Apache**

1. Abra o arquivo:
   ```
   C:\xampp\apache\conf\httpd.conf
   ```

2. Procure a linha (Ctrl+F):
   ```
   #LoadModule rewrite_module modules/mod_rewrite.so
   ```

3. Remova o `#` do início:
   ```
   LoadModule rewrite_module modules/mod_rewrite.so
   ```

4. Salve o arquivo

### **Passo 4: Reiniciar Apache**

1. Abra o XAMPP Control Panel
2. Clique em **Stop** no Apache
3. Clique em **Start** no Apache

## Testar

Após configurar, acesse no navegador:

- **Landing Page**: http://neurorastro.test
- **Registrar**: http://neurorastro.test/registrar
- **Tenant Teste**: http://clinica-teste.neurorastro.test

## URLs Atualizadas

Agora você deve usar `.test` em vez de `.localhost`:
- ✅ `clinica.neurorastro.test` (funciona)
- ❌ `clinica.localhost` (não funciona no XAMPP)

## Alternativa Mais Simples (Sem Subdomain)

Se não quiser configurar Virtual Hosts, você pode:

1. Usar `php artisan serve` no terminal
2. Acessar: `http://127.0.0.1:8000`
3. Subdomains funcionarão como: `http://clinica-teste.localhost:8000`

**Para usar php artisan serve:**
```bash
cd C:\xampp\htdocs\neuro-rastro
php artisan serve
```

Mantenha o terminal aberto e acesse: http://127.0.0.1:8000
