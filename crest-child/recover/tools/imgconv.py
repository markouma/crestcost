"""Convert the site's PNG photos to WebP at several widths. Usage: imgconv.py <orig dir> <out dir>"""
import sys,os,json
from PIL import Image
src,out=sys.argv[1],sys.argv[2]; os.makedirs(out,exist_ok=True); os.makedirs(os.path.join(out,'hero'),exist_ok=True)
manifest={}
for f in sorted(os.listdir(src)):
    if not f.lower().endswith('.png'): continue
    base=f[:-4]; im=Image.open(os.path.join(src,f)); w,h=im.size
    entry={'w':w,'h':h,'sizes':[]}
    if base.startswith('logo'):
        im=im.convert('RGBA')
        for tw in (290,580):
            r=im.resize((tw,round(h*tw/w)),Image.LANCZOS); p=os.path.join(out,f'{base}-{tw}.webp'); r.save(p,'WEBP',quality=90,method=6); entry['sizes'].append(tw)
            print(f'{base}-{tw}.webp',os.path.getsize(p))
    else:
        im=im.convert('RGB')
        for tw in (640,960,1280):
            r=im.resize((tw,round(h*tw/w)),Image.LANCZOS); p=os.path.join(out,f'{base}-{tw}.webp'); r.save(p,'WEBP',quality=78,method=6); entry['sizes'].append(tw)
            print(f'{base}-{tw}.webp',os.path.getsize(p))
        # hero: blurred and washed on the page, so smaller and softer is fine
        r=im.resize((1200,round(h*1200/w)),Image.LANCZOS); p=os.path.join(out,'hero',f'{base}.webp'); r.save(p,'WEBP',quality=55,method=6); entry['hero']=True
        print('hero/'+base+'.webp',os.path.getsize(p))
    manifest[base]=entry
json.dump(manifest,open(os.path.join(out,'manifest.json'),'w',encoding='utf-8'),indent=1)
print('files',sum(len(v['sizes'])+(1 if v.get('hero') else 0) for v in manifest.values()))
