/**
 * 墨白 Mobai · 轻量代码高亮
 *
 * 只为「看得清」服务：按语言逐个 token 扫描，输出带样式的 span，
 * 不解析语法树、不依赖第三方库，压缩前不到 8KB。
 * 支持 php / js / html / css / json / python / shell / sql / c-like 等常见语言。
 */
(function () {
    'use strict';

    var MAX_LENGTH = 20000;

    function esc(text) {
        return text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function words(list) {
        return new RegExp('\\b(?:' + list.join('|') + ')\\b', 'y');
    }

    var C_LIKE = ['if', 'else', 'for', 'while', 'do', 'switch', 'case', 'break', 'continue',
        'return', 'function', 'class', 'struct', 'enum', 'interface', 'extends', 'implements',
        'public', 'private', 'protected', 'static', 'final', 'const', 'let', 'var', 'new',
        'try', 'catch', 'finally', 'throw', 'throws', 'typeof', 'instanceof', 'void', 'int',
        'long', 'float', 'double', 'char', 'bool', 'boolean', 'string', 'String', 'true',
        'false', 'null', 'undefined', 'this', 'super', 'package', 'import', 'export',
        'default', 'async', 'await', 'yield', 'namespace', 'using', 'template', 'typename'];

    function rules(options) {
        var list = [];
        if (options.blockComment !== false) {
            list.push({ re: /\/\*[\s\S]*?\*\//y, cls: 'tok-comment' });
        }
        if (options.lineComment) {
            list.push({ re: options.lineComment, cls: 'tok-comment' });
        }
        if (options.tags) {
            list.push({ re: /<!--[\s\S]*?-->/y, cls: 'tok-comment' });
            list.push({ re: /<\/?[a-zA-Z][\w:.-]*/y, cls: 'tok-tag' });
            list.push({ re: /\/?>/y, cls: 'tok-tag' });
            list.push({ re: /[a-zA-Z_:][\w:.-]*(?=\s*=)/y, cls: 'tok-attr' });
            list.push({ re: /"[^"]*"|'[^']*'/y, cls: 'tok-string' });
            return list;
        }
        list.push({ re: /"(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*'|`(?:\\.|[^`\\])*`/y, cls: 'tok-string' });
        if (options.variables) {
            list.push({ re: options.variables, cls: 'tok-var' });
        }
        if (options.number !== false) {
            list.push({ re: /\b(?:0[xX][0-9a-fA-F]+|\d+(?:\.\d+)?(?:[eE][+-]?\d+)?)\b/y, cls: 'tok-number' });
        }
        if (options.keywords && options.keywords.length) {
            list.push({ re: words(options.keywords), cls: 'tok-keyword' });
        }
        if (options.decorators) {
            list.push({ re: options.decorators, cls: 'tok-builtin' });
        }
        list.push({ re: /[A-Za-z_$][\w$]*(?=\s*\()/y, cls: 'tok-function' });
        return list;
    }

    var LANGS = {
        php: {
            rules: rules({
                lineComment: /(?:\/\/|#)[^\n]*/y,
                keywords: C_LIKE.concat(['echo', 'print', 'foreach', 'as', 'endif', 'endforeach', 'isset', 'unset',
                    'empty', 'array', 'list', 'global', 'include', 'include_once', 'require', 'require_once', 'and', 'or', 'xor', 'fn']),
                variables: /\$[A-Za-z_]\w*/y
            }).concat([
                { re: /<\?(?:php|=)?|\?>/y, cls: 'tok-tag' }
            ])
        },
        js: {
            rules: rules({
                lineComment: /\/\/[^\n]*/y,
                keywords: C_LIKE.concat(['of', 'in', 'delete', 'with', 'debugger', 'arguments']),
                decorators: /=>|===|!==|\?\?|\.\.\./y
            })
        },
        json: {
            rules: [
                { re: /"(?:\\.|[^"\\])*"(?=\s*:)/y, cls: 'tok-attr' },
                { re: /"(?:\\.|[^"\\])*"/y, cls: 'tok-string' },
                { re: /\b(?:true|false|null)\b/y, cls: 'tok-keyword' },
                { re: /-?\b\d+(?:\.\d+)?(?:[eE][+-]?\d+)?\b/y, cls: 'tok-number' }
            ]
        },
        html: {
            rules: rules({ tags: true, lineComment: false, blockComment: false })
        },
        css: {
            rules: rules({
                lineComment: false,
                keywords: [],
                decorators: /@[\w-]+/y,
                variables: /--[\w-]+/y
            }).concat([
                { re: /[a-zA-Z-]+(?=\s*:)/y, cls: 'tok-attr' },
                { re: /#[0-9a-fA-F]{3,8}\b/y, cls: 'tok-number' }
            ])
        },
        python: {
            rules: rules({
                blockComment: false,
                lineComment: /#[^\n]*/y,
                keywords: ['def', 'class', 'return', 'if', 'elif', 'else', 'for', 'while', 'break', 'continue',
                    'import', 'from', 'as', 'with', 'try', 'except', 'finally', 'raise', 'lambda', 'None', 'True',
                    'False', 'and', 'or', 'not', 'in', 'is', 'pass', 'global', 'nonlocal', 'yield', 'assert', 'del',
                    'async', 'await', 'self'],
                decorators: /@[\w.]+/y
            })
        },
        shell: {
            rules: rules({
                blockComment: false,
                lineComment: /#[^\n]*/y,
                keywords: ['if', 'then', 'else', 'elif', 'fi', 'for', 'while', 'do', 'done', 'case', 'esac',
                    'function', 'return', 'export', 'local', 'echo', 'cd', 'source', 'set', 'unset'],
                variables: /\$\{[^}]+\}|\$[A-Za-z_]\w*/y
            }).concat([
                { re: /--?[\w-]+/y, cls: 'tok-attr' }
            ])
        },
        sql: {
            rules: rules({
                blockComment: false,
                lineComment: /--[^\n]*/y,
                keywords: ['SELECT', 'FROM', 'WHERE', 'INSERT', 'INTO', 'VALUES', 'UPDATE', 'SET', 'DELETE',
                    'JOIN', 'LEFT', 'RIGHT', 'INNER', 'OUTER', 'ON', 'GROUP', 'ORDER', 'BY', 'HAVING', 'LIMIT',
                    'OFFSET', 'CREATE', 'TABLE', 'ALTER', 'DROP', 'INDEX', 'PRIMARY', 'KEY', 'FOREIGN', 'NOT',
                    'NULL', 'DEFAULT', 'AND', 'OR', 'AS', 'DISTINCT', 'COUNT', 'SUM', 'AVG', 'LIKE', 'IN']
            })
        },
        yaml: {
            rules: [
                { re: /#[^\n]*/y, cls: 'tok-comment' },
                { re: /[\w.-]+(?=\s*:)/y, cls: 'tok-attr' },
                { re: /"(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*'/y, cls: 'tok-string' },
                { re: /\b(?:true|false|null|yes|no)\b/y, cls: 'tok-keyword' },
                { re: /\b\d+(?:\.\d+)?\b/y, cls: 'tok-number' }
            ]
        },
        text: {
            rules: []
        }
    };

    LANGS.generic = {
        rules: rules({
            lineComment: /(?:\/\/|#)[^\n]*/y,
            keywords: C_LIKE
        })
    };

    var ALIAS = {
        javascript: 'js', typescript: 'js', jsx: 'js', tsx: 'js', ts: 'js', node: 'js',
        xml: 'html', vue: 'html', svg: 'html', htm: 'html',
        scss: 'css', sass: 'css', less: 'css',
        py: 'python', python3: 'python',
        bash: 'shell', sh: 'shell', zsh: 'shell', console: 'shell', powershell: 'shell',
        mysql: 'sql', sqlite: 'sql', postgresql: 'sql', pgsql: 'sql',
        c: 'generic', cpp: 'generic', 'c++': 'generic', cs: 'generic', csharp: 'generic',
        java: 'generic', go: 'generic', golang: 'generic', rust: 'generic', kotlin: 'generic',
        swift: 'generic', objectivec: 'generic', yml: 'yaml', md: 'text', markdown: 'text',
        plain: 'text', plaintext: 'text', txt: 'text', ini: 'text', conf: 'text'
    };

    function detect(code) {
        if (/^\s*<\?php/.test(code)) return 'php';
        if (/^\s*<(!doctype|html|div|p|span|ul|li|section)/i.test(code)) return 'html';
        if (/^\s*[{\[]/.test(code) && /"\s*:/.test(code)) return 'json';
        if (/(^|\n)\s*(def|class)\s+\w+.*:/.test(code)) return 'python';
        if (/(^|\n)\s*(\$|#!\/bin\/|npm |git |cd |ls )/.test(code)) return 'shell';
        if (/(^|\n)\s*(SELECT|INSERT|UPDATE|DELETE|CREATE)\s/i.test(code)) return 'sql';
        if (/function\s+\w+\s*\(|=>|const\s+\w+\s*=/.test(code)) return 'js';
        if (/[a-z-]+\s*:\s*[^;]+;/.test(code)) return 'css';
        return 'generic';
    }

    function tokenize(code, lang) {
        var pack = LANGS[lang] || LANGS.generic;
        var out = '';
        var index = 0;
        var guard = 0;
        var length = code.length;

        while (index < length && guard++ < 40000) {
            var matched = false;
            for (var i = 0; i < pack.rules.length; i++) {
                var rule = pack.rules[i];
                rule.re.lastIndex = index;
                var result = rule.re.exec(code);
                if (result && result[0].length) {
                    out += '<span class="' + rule.cls + '">' + esc(result[0]) + '</span>';
                    index += result[0].length;
                    matched = true;
                    break;
                }
            }
            if (!matched) {
                out += esc(code.charAt(index));
                index++;
            }
        }

        if (index < length) {
            out += esc(code.slice(index));
        }

        return out;
    }

    function run() {
        var blocks = document.querySelectorAll('[data-mb-prose] pre > code');
        Array.prototype.forEach.call(blocks, function (code) {
            var raw = code.textContent;
            if (!raw || raw.length > MAX_LENGTH) return;
            if (code.getAttribute('data-highlighted') === '1') return;

            var className = code.className || '';
            var match = className.match(/(?:language|lang)-([a-z0-9+#]+)/i);
            var lang = match ? match[1].toLowerCase() : '';
            lang = ALIAS[lang] || lang;
            if (!LANGS[lang]) {
                lang = detect(raw);
            }
            if (lang === 'text') return;

            code.innerHTML = tokenize(raw, lang);
            code.setAttribute('data-highlighted', '1');
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();
