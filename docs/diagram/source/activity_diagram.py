"""
Activity Diagram SIMASET (swimlane Admin | Sistem | Database).
Jalankan: python3 activity_diagram.py  -> menghasilkan PNG di folder ../

Setiap node diletakkan di grid: (lajur, baris). Garis panah memakai jalur siku:
  v    : lurus ke bawah
  vh   : turun, belok mendatar, lalu turun ke atas node tujuan
  hv   : keluar dari sisi, mendatar, lalu turun ke atas node tujuan
  vh2  : turun sampai sejajar node tujuan, lalu mendatar masuk ke sisinya
  loop : keluar dari sisi ke "jalur" x tertentu, naik/turun, lalu masuk ke sisi node tujuan
"""
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from matplotlib.patches import FancyBboxPatch, Polygon, Circle, Rectangle

LANES = ["Admin", "Sistem", "Database"]
LANE_COLOR = ["#e3f2fd", "#f1f8e9", "#fff8e1"]
LW, RH = 3.4, 0.95          # lebar lajur, tinggi baris
BW, BH = 2.55, 0.62         # ukuran kotak aksi
DS = 0.26                   # setengah diagonal belah ketupat
FONT = "DejaVu Sans"


class Node:
    def __init__(self, nid, lane, row, kind, label=""):
        self.id, self.kind, self.label = nid, kind, label
        self.x = LANES.index(lane) * LW
        self.y = -row * RH

    def half(self):
        if self.kind == "action":
            return BW / 2, BH / 2
        if self.kind in ("decision", "merge"):
            return DS, DS
        return 0.18, 0.18

    def top(self):    return self.x, self.y + self.half()[1]
    def bottom(self): return self.x, self.y - self.half()[1]
    def left(self):   return self.x - self.half()[0], self.y
    def right(self):  return self.x + self.half()[0], self.y

    def draw(self, ax):
        if self.kind == "start":
            ax.add_patch(Circle((self.x, self.y), 0.17, color="black", zorder=3))
        elif self.kind == "end":
            ax.add_patch(Circle((self.x, self.y), 0.2, facecolor="white", edgecolor="black", lw=1.6, zorder=3))
            ax.add_patch(Circle((self.x, self.y), 0.13, color="black", zorder=4))
        elif self.kind in ("decision", "merge"):
            pts = [(self.x, self.y + DS), (self.x + DS, self.y), (self.x, self.y - DS), (self.x - DS, self.y)]
            ax.add_patch(Polygon(pts, closed=True, facecolor="white", edgecolor="#37474f", lw=1.4, zorder=3))
            if self.label:
                ax.text(self.x - DS - 0.08, self.y + 0.16, self.label, ha="right", va="bottom",
                        fontsize=9.5, fontname=FONT, style="italic", zorder=5)
        else:
            ax.add_patch(FancyBboxPatch((self.x - BW / 2, self.y - BH / 2), BW, BH,
                                        boxstyle="round,pad=0,rounding_size=0.2",
                                        facecolor="white", edgecolor="#37474f", lw=1.3, zorder=3))
            ax.text(self.x, self.y, self.label, ha="center", va="center", fontsize=10,
                    fontname=FONT, zorder=4, linespacing=1.25)


def path(src, dst, mode, channel=None):
    """Menghasilkan titik-titik jalur siku dari src ke dst."""
    if mode == "v":
        return [src.bottom(), dst.top()]
    if mode == "vh":
        ymid = dst.top()[1] + 0.22
        sx, sy = src.bottom()
        return [(sx, sy), (sx, ymid), (dst.x, ymid), dst.top()]
    if mode == "hv":
        start = src.right() if dst.x > src.x else src.left()
        return [start, (dst.x, start[1]), dst.top()]
    if mode == "vh2":
        end = dst.left() if dst.x > src.x else dst.right()
        sx, sy = src.bottom()
        return [(sx, sy), (sx, end[1]), end]
    if mode == "h":
        return [src.right(), dst.left()] if dst.x > src.x else [src.left(), dst.right()]
    if mode == "loop":
        start = src.right() if channel > src.x else src.left()
        end = dst.right() if channel > dst.x else dst.left()
        return [start, (channel, start[1]), (channel, end[1]), end]
    raise ValueError(mode)


def draw_edge(ax, pts, label=None, lpos=0, color="#263238"):
    xs, ys = zip(*pts)
    ax.plot(xs[:-1] + (xs[-1],), ys, color=color, lw=1.3, zorder=2, solid_joinstyle="miter")
    ax.annotate("", xy=pts[-1], xytext=pts[-2],
                arrowprops=dict(arrowstyle="-|>", color=color, lw=1.3, mutation_scale=14), zorder=2)
    if label:
        (x1, y1), (x2, y2) = pts[lpos], pts[lpos + 1]
        mx, my = x1 + (x2 - x1) * 0.5, y1 + (y2 - y1) * 0.5
        horizontal = abs(y2 - y1) < 1e-6
        ax.text(mx + (0 if horizontal else 0.08), my + (0.07 if horizontal else 0), label,
                ha="center" if horizontal else "left", va="bottom" if horizontal else "center",
                fontsize=9, fontname=FONT, color="#0d47a1", zorder=5,
                bbox=dict(facecolor="white", edgecolor="none", pad=0.5, alpha=0.85))


def build(filename, title, nodes, edges):
    rows = max(n[2] for n in nodes)
    nmap = {n[0]: Node(*n) for n in nodes}
    width = LW * len(LANES)
    height = (rows + 1.6) * RH

    fig, ax = plt.subplots(figsize=(width * 0.95, height * 0.95 + 0.6))
    top = 0.95 * RH
    bottom = -(rows + 0.6) * RH
    for i, lane in enumerate(LANES):
        x0 = i * LW - LW / 2
        ax.add_patch(Rectangle((x0, bottom), LW, top - bottom, facecolor=LANE_COLOR[i],
                               edgecolor="#78909c", lw=1.2, zorder=0))
        ax.add_patch(Rectangle((x0, top - 0.5), LW, 0.5, facecolor="#cfd8dc",
                               edgecolor="#78909c", lw=1.2, zorder=1))
        ax.text(i * LW, top - 0.25, lane, ha="center", va="center", fontsize=12,
                fontweight="bold", fontname=FONT, zorder=2)

    for e in edges:
        src, dst, mode = nmap[e[0]], nmap[e[1]], e[2]
        opts = e[3] if len(e) > 3 else {}
        pts = path(src, dst, mode, opts.get("channel"))
        draw_edge(ax, pts, opts.get("label"), opts.get("lpos", 0))

    for n in nmap.values():
        n.draw(ax)

    ax.set_xlim(-LW / 2 - 0.05, width - LW / 2 + 0.05)
    ax.set_ylim(bottom - 0.05, top + 0.05)
    ax.set_aspect("equal")
    ax.axis("off")
    ax.set_title(title, fontsize=15, fontname=FONT, pad=12)
    fig.savefig(f"../{filename}.png", dpi=150, bbox_inches="tight", facecolor="white")
    plt.close(fig)


CH_AS = LW / 2 + 0.14     # jalur sedikit di dalam lajur Sistem (dekat batas Admin)
CH_SD = LW * 1.5 + 0.14   # jalur sedikit di dalam lajur Database (dekat batas Sistem)

# ------------------------------------------------------------------
# 1. Tambah data (Create)
# ------------------------------------------------------------------
build("02_activity_tambah", "Activity Diagram - Tambah Data (Pengguna / Produk)",
      [
          ("s",   "Admin",    0, "start"),
          ("a1",  "Admin",    1, "action", "Klik tombol Tambah"),
          ("s1",  "Sistem",   2, "action", "Tampilkan form tambah"),
          ("a2",  "Admin",    3, "action", "Isi form lalu\nklik Simpan"),
          ("s2",  "Sistem",   4, "action", "Bersihkan input\n(sanitize)"),
          ("s3",  "Sistem",   5, "action", "Validasi input"),
          ("d1",  "Sistem",   6, "decision", "valid?"),
          ("s4",  "Sistem",   7, "action", "Tampilkan pesan error\n(SweetAlert2)"),
          ("db1", "Database", 7, "action", "INSERT data\n(prepared statement)"),
          ("s5",  "Sistem",   8, "action", "Redirect ke index.php\n+ notifikasi sukses"),
          ("a3",  "Admin",    9, "action", "Melihat data baru\ndi tabel"),
          ("e",   "Admin",   10, "end"),
      ],
      [
          ("s", "a1", "v"), ("a1", "s1", "vh"), ("s1", "a2", "vh"), ("a2", "s2", "vh"),
          ("s2", "s3", "v"), ("s3", "d1", "v"),
          ("d1", "s4", "v", {"label": "[tidak]"}),
          ("d1", "db1", "hv", {"label": "[ya]"}),
          ("s4", "a2", "loop", {"channel": CH_AS}),
          ("db1", "s5", "vh2"), ("s5", "a3", "vh"), ("a3", "e", "v"),
      ])

# ------------------------------------------------------------------
# 2. Ubah data (Update)
# ------------------------------------------------------------------
build("03_activity_ubah", "Activity Diagram - Ubah Data (Pengguna / Produk)",
      [
          ("s",   "Admin",    0, "start"),
          ("a1",  "Admin",    1, "action", "Klik tombol Edit"),
          ("s1",  "Sistem",   2, "action", "Ambil ID dari URL"),
          ("db1", "Database", 3, "action", "SELECT data\nberdasarkan ID"),
          ("d1",  "Sistem",   4, "decision", "ditemukan?"),
          ("s2",  "Sistem",   5, "action", "Tampilkan form\nberisi data lama"),
          ("a2",  "Admin",    6, "action", "Ubah data"),
          ("d2",  "Admin",    7, "decision", "tombol?"),
          ("s3",  "Sistem",   8, "action", "Bersihkan & validasi\ninput"),
          ("d3",  "Sistem",   9, "decision", "valid?"),
          ("s4",  "Sistem",  10, "action", "Tampilkan pesan error\n(SweetAlert2)"),
          ("db2", "Database",10, "action", "UPDATE data\n(prepared statement)"),
          ("s5",  "Sistem",  11, "action", "Siapkan notifikasi\nsukses"),
          ("m",   "Sistem",  12, "merge"),
          ("s6",  "Sistem",  13, "action", "Redirect ke index.php\n+ SweetAlert2"),
          ("a3",  "Admin",   14, "action", "Melihat daftar data"),
          ("e",   "Admin",   15, "end"),
      ],
      [
          ("s", "a1", "v"), ("a1", "s1", "vh"), ("s1", "db1", "vh"), ("db1", "d1", "vh"),
          ("d1", "s2", "v", {"label": "[ya]"}),
          ("d1", "m", "loop", {"channel": CH_SD, "label": "[tidak]\npesan \"Data tidak\nditemukan\"", "lpos": 1}),
          ("s2", "a2", "vh"), ("a2", "d2", "v"),
          ("d2", "s3", "hv", {"label": "[Simpan]"}),
          ("d2", "m", "vh2", {"label": "[Batal]"}),
          ("s3", "d3", "v"),
          ("d3", "s4", "v", {"label": "[tidak]"}),
          ("d3", "db2", "hv", {"label": "[ya]"}),
          ("s4", "a2", "loop", {"channel": CH_AS}),
          ("db2", "s5", "vh2"), ("s5", "m", "v"), ("m", "s6", "v"), ("s6", "a3", "vh"), ("a3", "e", "v"),
      ])

# ------------------------------------------------------------------
# 3. Hapus data (Delete)
# ------------------------------------------------------------------
build("04_activity_hapus", "Activity Diagram - Hapus Data (Pengguna / Produk)",
      [
          ("s",   "Admin",    0, "start"),
          ("a1",  "Admin",    1, "action", "Klik tombol Hapus"),
          ("s1",  "Sistem",   2, "action", "Tampilkan konfirmasi\nSweetAlert2"),
          ("d1",  "Admin",    3, "decision", "pilihan?"),
          ("s2",  "Sistem",   4, "action", "Cek nama tabel\n(whitelist) & ID"),
          ("d2",  "Sistem",   5, "decision", "valid?"),
          ("s3",  "Sistem",   6, "action", "Siapkan pesan error"),
          ("db1", "Database", 6, "action", "DELETE data\n(prepared statement)"),
          ("s4",  "Sistem",   7, "action", "Redirect ke index.php\n+ notifikasi SweetAlert2"),
          ("m",   "Admin",    8, "merge"),
          ("a2",  "Admin",    9, "action", "Melihat daftar data"),
          ("e",   "Admin",   10, "end"),
      ],
      [
          ("s", "a1", "v"), ("a1", "s1", "vh"), ("s1", "d1", "vh"),
          ("d1", "s2", "hv", {"label": "[Ya, Hapus!]"}),
          ("d1", "m", "v", {"label": "[Batal]\ndialog ditutup,\ndata tetap"}),
          ("s2", "d2", "v"),
          ("d2", "s3", "v", {"label": "[tidak]"}),
          ("d2", "db1", "hv", {"label": "[ya]"}),
          ("s3", "s4", "v"), ("db1", "s4", "vh2"),
          ("s4", "m", "vh2"), ("m", "a2", "v"), ("a2", "e", "v"),
      ])

print("selesai")
