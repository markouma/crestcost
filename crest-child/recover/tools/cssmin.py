"""CSS minifier that walks the file: comments dropped, strings and url() kept byte for byte, whitespace collapsed elsewhere."""
import re,sys,gzip
def minify(s):
    out=[]; code=[]; i=0; n=len(s)
    def flush():
        if not code: return
        c=''.join(code); code.clear()
        c=re.sub(r'\s+',' ',c)
        c=re.sub(r' ?([{};,>~]) ?',r'\1',c)
        c=re.sub(r':\s+',':',c)
        c=c.replace(';}','}')
        out.append(c)
    while i<n:
        ch=s[i]
        if s.startswith('/*',i):
            j=s.find('*/',i+2); i=n if j<0 else j+2; code.append(' '); continue
        if ch in '"\'':
            j=i+1
            while j<n and s[j]!=ch:
                j+=2 if s[j]=='\\' else 1
            flush(); out.append(s[i:j+1]); i=j+1; continue
        if s.startswith('url(',i):
            j=s.find(')',i); j=n-1 if j<0 else j
            flush(); out.append(s[i:j+1]); i=j+1; continue
        code.append(ch); i+=1
    flush()
    r=''.join(out).strip()
    r=re.sub(r'} ?(?=[^ ])','}',r)
    return r
if __name__=='__main__':
    src=open(sys.argv[1],encoding='utf-8').read()
    o=minify(src)
    ver=re.search(r'^Version:\s*(\S+)',src,re.M)
    banner='/*! Crest Child v%s - style.css with its comments and spacing removed; edit style.css, then rebuild this file with recover/tools/cssmin.py */\n'%(ver.group(1) if ver else '?')
    open(sys.argv[2],'w',encoding='utf-8',newline='\n').write(banner+o+'\n')
    print('raw',len(src),'min',len(o),'gzip raw',len(gzip.compress(src.encode())),'gzip min',len(gzip.compress(o.encode())))
    print('braces raw',src.count('{'),src.count('}'),'min',o.count('{'),o.count('}'))
    print('semicolons raw',src.count(';'),'min',o.count(';'))
