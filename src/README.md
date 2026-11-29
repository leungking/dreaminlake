# DreamInLake 源码说明

`style.css` / `media.js` 的未压缩源码放在这里；主题根目录的同名文件是压缩后发行的版本（文件头有注明）。

- 改样式/脚本：先改这里的源码，再用下面的命令重新压缩，覆盖主题根目录的同名文件，并同步升版本号（`header.php` 的 `style.css?v=`、`footer.php` 的 `media.js?v=`，日期+字母，如 `20261129c`）。
- 压缩命令（在主题根目录执行，本机有 node/npx 即可）：
  - CSS：`npx --yes clean-css-cli -o style.css src/style.css`
  - JS：`npx --yes terser src/media.js --compress --mangle -o media.js`
- 压缩后在文件头补一行版本注释，说明源码位置。
