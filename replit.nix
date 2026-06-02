{ pkgs }: {
  deps = [
    pkgs.php83
    pkgs.php83Extensions.pdo
    pkgs.php83Extensions.pdo_mysql
    pkgs.php83Extensions.mbstring
    pkgs.php83Extensions.tokenizer
    pkgs.php83Extensions.xml
    pkgs.php83Extensions.ctype
    pkgs.php83Extensions.fileinfo
    pkgs.php83Extensions.openssl
    pkgs.php83Extensions.bcmath
    pkgs.php83Extensions.gd
    pkgs.php83Extensions.curl
    pkgs.php83Extensions.zip
    pkgs.php83Extensions.json
    pkgs.mysql80
    pkgs.nodejs_20
    pkgs.git
    pkgs.curl
    pkgs.wget
  ];

  env = {
    PHPRC = "";
  };
}
