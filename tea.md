# Wireshark Cheatsheet

## 1. Capture Filters (BPF syntax)

Applied **before** capture starts (Capture → Capture Filters). They use BPF syntax, which is different from display filters.

| Goal | Filter |
|---|---|
| Single host | `host 192.168.1.10` |
| Source / destination host | `src host 10.0.0.5` / `dst host 10.0.0.5` |
| Network | `net 192.168.1.0/24` |
| Port | `port 443` |
| Port range | `portrange 8000-8080` |
| Source / dest port | `src port 53` / `dst port 80` |
| Protocol | `tcp`, `udp`, `icmp`, `arp`, `ip6` |
| MAC address | `ether host aa:bb:cc:dd:ee:ff` |
| Exclude traffic | `not port 22` |
| Combine | `host 10.0.0.5 and (port 80 or port 443)` |
| Broadcast / multicast | `broadcast` / `multicast` |
| TCP SYN only | `tcp[tcpflags] & tcp-syn != 0` |
| TCP RST only | `tcp[tcpflags] & tcp-rst != 0` |
| VLAN | `vlan 100` |
| Packet size | `less 128` / `greater 1000` |

---

## 2. Display Filters

Applied **after** capture (the filter bar). Green bar = valid, red = invalid, yellow = valid but may behave unexpectedly.

### Comparison operators

| Operator | Alt | Meaning |
|---|---|---|
| `==` | `eq` | Equal |
| `!=` | `ne` | Not equal |
| `>` | `gt` | Greater than |
| `<` | `lt` | Less than |
| `>=` | `ge` | Greater or equal |
| `<=` | `le` | Less or equal |
| `contains` | | Field contains value |
| `matches` | `~` | Regex match (case-insensitive with `(?i)`) |
| `in` | | Set membership, e.g. `tcp.port in {80 443 8080}` |

### Logical operators

| Operator | Alt |
|---|---|
| `&&` | `and` |
| `\|\|` | `or` |
| `!` | `not` |
| `^^` | `xor` |

### Slicing and bit operations

```
eth.src[0:3] == 00:11:22          # first 3 bytes
tcp.flags & 0x02                  # SYN bit set
frame[0:4] == 47:45:54:20         # bytes at offset
ip.addr == 10.0.0.0/8             # CIDR match
```

### IP / General

```
ip.addr == 192.168.1.1            # src OR dst
ip.src == 192.168.1.1
ip.dst == 192.168.1.1
!(ip.addr == 192.168.1.1)         # correct way to exclude (NOT ip.addr != ...)
ip.addr == 10.0.0.0/24
ip.ttl < 10
ip.flags.mf == 1                  # more fragments
ip.fragment
ipv6.addr == fe80::1
eth.addr == aa:bb:cc:dd:ee:ff
eth.dst == ff:ff:ff:ff:ff:ff      # broadcast
vlan.id == 100
frame.len > 1000
frame.number >= 100 && frame.number <= 200
frame.time >= "2026-11-12 10:00:00"
frame.time_delta > 1              # gap >1s between packets
frame.time_relative > 5
frame.marked == 1
frame.comment
```

### TCP

```
tcp
tcp.port == 443
tcp.srcport == 443
tcp.dstport == 80
tcp.flags.syn == 1 && tcp.flags.ack == 0    # connection attempts
tcp.flags.syn == 1 && tcp.flags.ack == 1    # SYN-ACK
tcp.flags.reset == 1                        # RST
tcp.flags.fin == 1
tcp.flags.push == 1
tcp.flags == 0x012                          # SYN+ACK exactly
tcp.stream == 5                             # specific conversation
tcp.len > 0                                 # packets with payload
tcp.window_size == 0
tcp.window_size < 1000
tcp.seq == 1
tcp.ack == 1
tcp.options.mss_val
tcp.time_delta > 1
tcp.payload contains "password"
```

### TCP analysis flags (Wireshark's expert detection)

```
tcp.analysis.flags                          # ANY TCP problem
tcp.analysis.retransmission
tcp.analysis.fast_retransmission
tcp.analysis.spurious_retransmission
tcp.analysis.duplicate_ack
tcp.analysis.lost_segment
tcp.analysis.out_of_order
tcp.analysis.zero_window
tcp.analysis.window_full
tcp.analysis.window_update
tcp.analysis.keep_alive
tcp.analysis.reused_ports
tcp.analysis.ack_rtt > 0.2                  # slow ACKs (200 ms)
tcp.analysis.bytes_in_flight
```

### UDP

```
udp
udp.port == 53
udp.srcport == 5353
udp.length > 500
```

### ICMP / ICMPv6

```
icmp
icmp.type == 8                    # echo request
icmp.type == 0                    # echo reply
icmp.type == 3                    # destination unreachable
icmp.type == 11                   # TTL exceeded (traceroute)
icmp.code == 3                    # port unreachable (with type 3)
icmpv6
icmpv6.type == 135                # neighbor solicitation
```

### ARP

```
arp
arp.opcode == 1                   # request
arp.opcode == 2                   # reply
arp.duplicate-address-detected    # duplicate IP
arp.src.proto_ipv4 == 192.168.1.1
arp.isgratuitous
```

### DNS

```
dns
dns.qry.name == "example.com"
dns.qry.name contains "google"
dns.qry.type == 1                 # A
dns.qry.type == 28                # AAAA
dns.qry.type == 15                # MX
dns.qry.type == 16                # TXT
dns.flags.response == 0           # queries only
dns.flags.response == 1           # responses only
dns.flags.rcode != 0              # DNS errors
dns.flags.rcode == 3              # NXDOMAIN
dns.a == 93.184.216.34
dns.time > 0.5                    # slow responses
dns.count.answers > 5
```

### DHCP

```
dhcp
bootp.option.dhcp == 1            # Discover
bootp.option.dhcp == 2            # Offer
bootp.option.dhcp == 3            # Request
bootp.option.dhcp == 5            # ACK
bootp.option.dhcp == 6            # NAK
bootp.hw.mac_addr == aa:bb:cc:dd:ee:ff
```

### HTTP

```
http
http.request
http.response
http.request.method == "GET"
http.request.method == "POST"
http.request.uri contains "login"
http.request.full_uri contains "api"
http.host == "example.com"
http.user_agent contains "curl"
http.response.code == 200
http.response.code >= 400
http.response.code == 404
http.content_type contains "json"
http.cookie
http.set_cookie
http.authorization
http.referer
http.content_length > 100000
http.time > 1                     # slow responses
http2
http2.type == 1                   # HEADERS frame
```

### TLS / SSL

```
tls
tls.handshake
tls.handshake.type == 1           # Client Hello
tls.handshake.type == 2           # Server Hello
tls.handshake.type == 11          # Certificate
tls.handshake.type == 14          # Server Hello Done
tls.handshake.extensions_server_name contains "example"   # SNI
tls.handshake.version == 0x0303   # TLS 1.2
tls.record.version == 0x0301      # TLS 1.0
tls.alert_message
tls.alert_message.level == 2      # fatal
tls.handshake.ciphersuite
tls.handshake.certificate
x509sat.printableString contains "example"
```

### SMB / FTP / SSH / Telnet / SMTP

```
smb || smb2
smb2.cmd == 5                     # Create
smb2.nt_status != 0
ftp
ftp.request.command == "USER"
ftp.request.command == "PASS"
ftp.response.code == 530          # login failed
ftp-data
ssh
ssh.protocol
telnet
smtp
smtp.req.command == "MAIL"
imap
pop
```

### Other protocols

```
ntp
snmp
syslog
ldap
kerberos
radius
tftp
bgp
ospf
stp
lldp
cdp
vrrp
hsrp
mdns
ssdp
nbns
quic
mqtt
modbus
```

### VoIP

```
sip
sip.Method == "INVITE"
sip.Status-Code == 200
rtp
rtcp
rtp.ssrc == 0x12345678
rtp.payload_type == 0             # PCMU
```

### 802.11 Wireless

```
wlan
wlan.fc.type_subtype == 0x08      # Beacon
wlan.fc.type_subtype == 0x04      # Probe request
wlan.fc.type_subtype == 0x05      # Probe response
wlan.fc.type_subtype == 0x0c      # Deauth
wlan.fc.type_subtype == 0x0b      # Authentication
wlan.fc.retry == 1
wlan.ssid == "MyWiFi"
wlan.bssid == aa:bb:cc:dd:ee:ff
eapol                             # WPA handshake
wlan_radio.signal_dbm < -75
```

### Expert Info filters

```
_ws.expert                        # anything flagged
_ws.expert.severity == error
_ws.expert.severity == warning
_ws.expert.severity == note
_ws.expert.group == "Sequence"
_ws.malformed
```

### Useful combos

```
# Everything from a host except noise
ip.addr == 10.0.0.5 && !(arp || dns || icmp || mdns || ssdp)

# Failed / slow web activity
http.response.code >= 400 || http.time > 2

# Connection problems
tcp.flags.reset == 1 || tcp.analysis.retransmission || tcp.analysis.zero_window

# New outbound connections
tcp.flags.syn == 1 && tcp.flags.ack == 0 && ip.src == 10.0.0.5

# Cleartext credentials
http.authorization || ftp.request.command == "PASS" || (http.request.method == "POST" && urlencoded-form)

# Web traffic only
tcp.port in {80 443 8080 8443}

# Remove local chatter
!(eth.dst[0] & 1)                 # excludes multicast/broadcast
```

---

## 3. Keyboard Shortcuts

### Capture and file

| Shortcut | Action |
|---|---|
| `Ctrl+E` | Start / stop capture |
| `Ctrl+K` | Capture options |
| `Ctrl+R` | Restart capture |
| `Ctrl+O` | Open file |
| `Ctrl+S` | Save |
| `Ctrl+Shift+S` | Save as |
| `Ctrl+W` | Close file |
| `Ctrl+Q` | Quit |
| `Ctrl+P` | Print |

### Navigation

| Shortcut | Action |
|---|---|
| `Ctrl+G` | Go to packet number |
| `Ctrl+F` | Find packet |
| `Ctrl+N` / `Ctrl+Down` | Next packet |
| `Ctrl+P` / `Ctrl+Up` | Previous packet |
| `Ctrl+.` | Next packet in conversation |
| `Ctrl+,` | Previous packet in conversation |
| `Ctrl+Alt+Right` | Go forward (history) |
| `Ctrl+Alt+Left` | Go back (history) |
| `Ctrl+Home` / `Ctrl+End` | First / last packet |
| `Alt+Right` / `Alt+Left` | Next / previous in history |
| `Ctrl+Shift+N` / `Ctrl+Shift+B` | Next / previous marked |
| `Ctrl+Alt+N` / `Ctrl+Alt+B` | Next / previous packet with comment |

### Marking and ignoring

| Shortcut | Action |
|---|---|
| `Ctrl+M` | Mark / unmark packet |
| `Ctrl+Shift+M` | Mark all displayed |
| `Ctrl+Alt+M` | Unmark all |
| `Ctrl+D` | Ignore / unignore packet |
| `Ctrl+Shift+D` | Ignore all displayed |
| `Ctrl+T` | Set / unset time reference |
| `Ctrl+Alt+T` | Next time reference |
| `Ctrl+Alt+C` | Packet comment |

### Filtering and analysis

| Shortcut | Action |
|---|---|
| `Ctrl+/` | Focus the display filter bar |
| `Ctrl+Shift+F` | Apply as filter menu |
| `Ctrl+Alt+Shift+T` | Follow TCP stream |
| `Ctrl+Alt+Shift+U` | Follow UDP stream |
| `Ctrl+Alt+Shift+S` | Follow TLS stream |
| `Ctrl+Alt+Shift+H` | Follow HTTP stream |
| `Ctrl+Shift+E` | Expert Info |
| `Ctrl+Shift+O` | Open recent file |

### View

| Shortcut | Action |
|---|---|
| `Ctrl++` / `Ctrl+-` | Zoom in / out |
| `Ctrl+=` | Reset zoom |
| `Ctrl+Shift+R` | Reload as file format/capture |
| `Ctrl+R` | Reload (when a file is open) |
| `Ctrl+Shift+A` | Auto-scroll toggle (when live) |
| `Ctrl+Right` / `Ctrl+Left` | Expand / collapse subtree |
| `Shift+Right` | Expand subtrees |
| `Ctrl+Shift+Right` | Expand all |
| `Ctrl+Shift+Left` | Collapse all |

### Time display formats

| Shortcut | Format |
|---|---|
| `Ctrl+Alt+1` | Date and time of day |
| `Ctrl+Alt+2` | Year, day of year, time |
| `Ctrl+Alt+3` | Time of day |
| `Ctrl+Alt+4` | Seconds since 1970 |
| `Ctrl+Alt+5` | Seconds since beginning of capture |
| `Ctrl+Alt+6` | Seconds since previous captured packet |
| `Ctrl+Alt+7` | Seconds since previous displayed packet |
| `Ctrl+Alt+8` | UTC date and time |

---

## 4. Right-click Workflow

| Action | Result |
|---|---|
| Right-click field → **Apply as Filter → Selected** | Filter on that value |
| **… → Not Selected** | Exclude that value |
| **… → …and Selected / …or Selected** | Combine with existing filter |
| **Prepare as Filter** | Put in filter bar without applying |
| **Apply as Column** | Add field as a packet list column |
| **Conversation Filter** | Filter on the conversation (TCP/UDP/IP/Ethernet) |
| **Follow → TCP/UDP/TLS/HTTP Stream** | Reassemble the conversation |
| **Copy → Bytes / Value / as Filter** | Copy data |
| **Export Packet Bytes** | Save raw bytes |
| **Decode As…** | Force a protocol on a non-standard port |

---

## 5. Statistics Menu

| Menu | Use it for |
|---|---|
| **Capture File Properties** | Summary, duration, packet count, comments |
| **Resolved Addresses** | Name resolution table |
| **Protocol Hierarchy** | Protocol breakdown by % of traffic |
| **Conversations** | Top talkers per pair (Eth, IPv4, IPv6, TCP, UDP) |
| **Endpoints** | Traffic per single host |
| **Packet Lengths** | Size distribution |
| **I/O Graphs** | Throughput, packets/sec, with custom filters |
| **Service Response Time** | Response times for DNS, SMB, etc. |
| **DHCP (BOOTP)** | DHCP stats |
| **Flow Graph** | Sequence diagram of a conversation |
| **HTTP → Requests / Packet Counter / Load Distribution** | Web stats |
| **TCP Stream Graphs → Time Sequence (Stevens / tcptrace)** | Visualize throughput and loss |
| **TCP Stream Graphs → Window Scaling** | Window size over time |
| **TCP Stream Graphs → Round Trip Time** | RTT per stream |
| **DNS** | Query and response stats |
| **Expert Information** (Analyze menu) | Errors, warnings, notes |
| **Telephony → VoIP Calls / RTP Streams** | VoIP quality (jitter, loss, MOS) |
| **Wireless → WLAN Traffic** | Wi-Fi network overview |

---

## 6. TCP Troubleshooting Quick Reference

| Symptom | Look for | Filter |
|---|---|---|
| Slow connection setup | Delay between SYN and SYN-ACK | `tcp.flags.syn==1` + check delta |
| Connection refused | RST in reply to SYN | `tcp.flags.reset==1` |
| Packet loss | Retransmissions, dup ACKs | `tcp.analysis.retransmission \|\| tcp.analysis.duplicate_ack` |
| Receiver overloaded | Zero window | `tcp.analysis.zero_window` |
| Network congestion | Fast retransmits, window shrinking | `tcp.analysis.fast_retransmission` |
| Slow application | Long gap after request, before response | `tcp.time_delta > 1` |
| Slow server | High time between request and response | `http.time > 1` |
| Idle connection killed | RST / FIN after long idle | `tcp.flags.reset==1` |
| MTU / fragmentation | ICMP type 3 code 4, large packets dropped | `icmp.type==3 && icmp.code==4` |
| Out-of-order delivery | Out of order flags | `tcp.analysis.out_of_order` |

**Setup hint:** add `tcp.time_delta` as a column and enable *Edit → Preferences → Protocols → TCP → "Calculate conversation timestamps"*.

### TCP flags reference

| Flag | Hex | Meaning |
|---|---|---|
| FIN | 0x01 | Close connection |
| SYN | 0x02 | Open connection |
| RST | 0x04 | Abort connection |
| PSH | 0x08 | Push data immediately |
| ACK | 0x10 | Acknowledge |
| URG | 0x20 | Urgent data |
| ECE | 0x40 | ECN echo |
| CWR | 0x80 | Congestion window reduced |

Common combinations: `0x002` SYN, `0x012` SYN-ACK, `0x010` ACK, `0x018` PSH-ACK, `0x011` FIN-ACK, `0x004` RST, `0x014` RST-ACK.

---

## 7. Default Packet List Colors

| Color | Meaning |
|---|---|
| Light purple | TCP |
| Light blue | UDP |
| Black bg / red text | TCP problems (RST, retransmissions, etc.) |
| Light green | HTTP |
| Light yellow | Windows-specific traffic (SMB, NetBIOS) |
| Dark yellow | Routing (OSPF, BGP, etc.) |
| Pale pink | ICMP |
| Gray | TCP SYN/FIN, other |

Edit via **View → Coloring Rules**.

---

## 8. Decrypting TLS

### Using the key log file (recommended)

1. Set the environment variable before launching the browser or app:
   ```bash
   # Linux / macOS
   export SSLKEYLOGFILE=~/sslkeys.log
   # Windows (PowerShell)
   setx SSLKEYLOGFILE "C:\sslkeys.log"
   ```
2. Wireshark: **Edit → Preferences → Protocols → TLS → (Pre)-Master-Secret log filename** → point to the file.
3. Reload the capture. Decrypted data appears in the **Decrypted TLS** tab at the bottom of the packet bytes pane.

### Using a server private key (RSA key exchange only)

**Edit → Preferences → Protocols → TLS → RSA keys list → Add**. This does **not** work for ECDHE / forward secrecy ciphers, which is why the key log method is preferred.

### Decrypting WPA/WPA2

**Edit → Preferences → Protocols → IEEE 802.11 → Enable decryption → Decryption keys**. Add `wpa-pwd` with `password:SSID`. You must capture the 4-way EAPOL handshake.

---

## 9. Capture Setup Tips

| Task | How |
|---|---|
| Choose interface | Capture → Options → Input |
| Promiscuous mode | Enabled by default in Capture Options |
| Monitor mode (Wi-Fi) | Capture Options → Monitor column (Linux/macOS) |
| Ring buffer | Capture Options → Output → Create new file after N MB / seconds, keep N files |
| Stop conditions | Capture Options → Options (packets, size, duration) |
| Snaplen | Capture Options → Input → Snaplen (limit bytes per packet) |
| Capture on remote machine | `ssh user@host "tcpdump -U -s0 -w - 'not port 22'" \| wireshark -k -i -` |
| Capture on Linux without root | `sudo dpkg-reconfigure wireshark-common`, then add the user to the `wireshark` group |

### Capture position tips

- Use a **SPAN / mirror port** or a **network TAP** for switch environments.
- Capture at **both ends** of a connection to determine where loss/delay occurs.
- Capturing on the host itself can show checksum errors due to NIC offloading. That is usually a false positive, and you can disable it in Preferences → Protocols → IPv4/TCP/UDP → "Validate checksum".

---

## 10. Recommended Custom Columns

Add via right-click on a field → **Apply as Column**, or Preferences → Appearance → Columns.

| Column | Field |
|---|---|
| TCP stream | `tcp.stream` |
| Delta time displayed | `frame.time_delta_displayed` |
| TCP delta | `tcp.time_delta` |
| Source port | `tcp.srcport` |
| Dest port | `tcp.dstport` |
| TCP window | `tcp.window_size` |
| HTTP host | `http.host` |
| HTTP URI | `http.request.uri` |
| DNS query | `dns.qry.name` |
| TLS SNI | `tls.handshake.extensions_server_name` |
| TTL | `ip.ttl` |
| VLAN | `vlan.id` |
| Signal (Wi-Fi) | `wlan_radio.signal_dbm` |

**Tip:** create separate **Profiles** (Edit → Configuration Profiles) for different jobs (e.g. "Troubleshooting", "Wi-Fi", "VoIP") with their own columns, colors, and filter buttons.

---

## 11. Name Resolution

**Edit → Preferences → Name Resolution**

| Option | Notes |
|---|---|
| Resolve MAC addresses | Maps OUI to vendor (fast, offline) |
| Resolve transport names | Port number to service name |
| Resolve network (IP) addresses | Does reverse DNS, which **generates DNS traffic** and slows things down; keep off for sensitive captures |
| Use captured DNS packets | Resolves names from the capture itself |

Override per view: **View → Name Resolution**.

---

## 12. Decode As

When traffic runs on a non-standard port:

1. Select a packet → **Analyze → Decode As…**
2. Set the field (e.g. `TCP port`), the value (e.g. `8888`), and the protocol (e.g. `HTTP`).

---

## 13. Exporting and Extracting Files

| Task | Menu |
|---|---|
| Export HTTP objects | File → Export Objects → HTTP |
| Export SMB / TFTP / IMF / DICOM objects | File → Export Objects → … |
| Export specified packets | File → Export Specified Packets |
| Export dissections as text/CSV/JSON | File → Export Packet Dissections |
| Export raw bytes | Right-click bytes → Export Packet Bytes |
| Save a stream | Follow Stream → Save as… |
| Extract RTP audio | Telephony → RTP → Stream Analysis / Play Streams |

---

## 14. TShark (CLI)

### Basics

```bash
tshark -D                                  # list interfaces
tshark -i eth0                             # live capture
tshark -i eth0 -c 100                      # stop after 100 packets
tshark -i eth0 -a duration:60              # stop after 60 s
tshark -i eth0 -f "port 80"                # capture filter
tshark -i eth0 -w out.pcapng               # write to file
tshark -r in.pcapng                        # read file
tshark -r in.pcapng -Y "http.request"      # display filter
tshark -r in.pcapng -c 10                  # first 10 packets
```

### Output control

```bash
tshark -r f.pcap -T fields -e ip.src -e ip.dst -e tcp.port        # specific fields
tshark -r f.pcap -T fields -E header=y -E separator=, -e frame.time -e ip.src   # CSV with header
tshark -r f.pcap -T json                                          # JSON
tshark -r f.pcap -T pdml                                          # XML
tshark -r f.pcap -V                                               # full packet detail
tshark -r f.pcap -x                                               # hex + ASCII dump
tshark -r f.pcap -O http                                          # detail for one protocol only
tshark -r f.pcap -q -z conv,tcp                                   # quiet + stats
```

### Statistics (`-z`)

```bash
tshark -r f.pcap -q -z io,phs              # protocol hierarchy
tshark -r f.pcap -q -z conv,ip             # IP conversations
tshark -r f.pcap -q -z conv,tcp            # TCP conversations
tshark -r f.pcap -q -z endpoints,ip        # endpoints
tshark -r f.pcap -q -z http,tree           # HTTP stats
tshark -r f.pcap -q -z http_req,tree       # HTTP requests
tshark -r f.pcap -q -z dns,tree            # DNS stats
tshark -r f.pcap -q -z io,stat,1           # packets per second
tshark -r f.pcap -q -z expert              # expert info
tshark -r f.pcap -q -z follow,tcp,ascii,0  # follow TCP stream 0
```

### Useful one-liners

```bash
# Top DNS queries
tshark -r f.pcap -Y dns.flags.response==0 -T fields -e dns.qry.name | sort | uniq -c | sort -rn | head

# All HTTP hosts and URIs
tshark -r f.pcap -Y http.request -T fields -e http.host -e http.request.uri

# Unique source IPs
tshark -r f.pcap -T fields -e ip.src | sort -u

# TLS SNI list
tshark -r f.pcap -Y "tls.handshake.type==1" -T fields -e tls.handshake.extensions_server_name | sort -u

# Decrypt TLS with key log
tshark -r f.pcap -o tls.keylog_file:sslkeys.log -Y http2

# Ring buffer capture: 10 files of 100 MB
tshark -i eth0 -b filesize:102400 -b files:10 -w cap.pcapng

# Extract HTTP objects
tshark -r f.pcap --export-objects http,./out_dir

# Decode traffic on a non-standard port
tshark -r f.pcap -d tcp.port==8888,http
```

---

## 15. Companion Command-Line Tools

| Tool | Purpose | Example |
|---|---|---|
| `capinfos` | Capture file summary | `capinfos file.pcapng` |
| `editcap` | Edit, split, convert capture files | `editcap -c 10000 in.pcap out.pcap` (split by packet count) |
| | Remove duplicates | `editcap -d in.pcap out.pcap` |
| | Trim by time | `editcap -A "2026-11-12 10:00:00" -B "2026-11-12 10:05:00" in.pcap out.pcap` |
| | Convert format | `editcap -F pcap in.pcapng out.pcap` |
| `mergecap` | Merge captures | `mergecap -w merged.pcapng a.pcap b.pcap` |
| `text2pcap` | Hex dump to pcap | `text2pcap dump.txt out.pcap` |
| `dumpcap` | Lightweight capture engine | `dumpcap -i eth0 -w out.pcapng` |
| `reordercap` | Sort packets by timestamp | `reordercap in.pcap out.pcap` |
| `rawshark` | Read raw packet streams | |

---

## 16. Security / Threat-Hunting Filters

```
# Port scan (many SYNs, few ACKs)
tcp.flags.syn==1 && tcp.flags.ack==0

# ARP spoofing / poisoning
arp.duplicate-address-detected || arp.opcode==2

# Possible DNS tunneling (long names)
dns.qry.name.len > 50

# Possible DNS exfil via TXT
dns.qry.type == 16

# Cleartext protocols
telnet || ftp || http.authorization || pop || imap

# SMB activity
smb2 && smb2.cmd == 5

# Deauth attack
wlan.fc.type_subtype == 0x0c

# ICMP tunneling / large pings
icmp && frame.len > 128

# Non-standard HTTP ports
http && !(tcp.port in {80 8080})

# Outdated TLS
tls.record.version == 0x0301 || tls.record.version == 0x0302

# Beaconing: check I/O Graph with the filter on a single destination IP
ip.dst == <suspect-ip>
```

---

## 17. Preferences Worth Changing

| Setting | Location | Why |
|---|---|---|
| Disable network name resolution | Preferences → Name Resolution | Avoids DNS noise and slowness |
| Allow subdissector to reassemble TCP streams | Protocols → TCP | Proper HTTP/TLS reassembly |
| Relative sequence numbers | Protocols → TCP | Easier to read |
| Validate checksum if possible | Protocols → IPv4/TCP/UDP | Turn **off** when capturing on the same host as NIC offload |
| Default time format | Appearance → Columns | Use "Seconds Since Previous Displayed Packet" for troubleshooting |
| Auto scroll in live capture | Capture | Toggle as needed |
| Protocol "Heuristic dissection" | Analyze → Enabled Protocols | Detect protocols on odd ports |

---

## 18. Common Port Reference

| Port | Protocol | Port | Protocol |
|---|---|---|---|
| 20/21 | FTP | 389 / 636 | LDAP / LDAPS |
| 22 | SSH | 443 | HTTPS |
| 23 | Telnet | 445 | SMB |
| 25 / 587 / 465 | SMTP | 514 | Syslog |
| 53 | DNS | 993 / 995 | IMAPS / POP3S |
| 67/68 | DHCP | 1433 | MSSQL |
| 69 | TFTP | 3306 | MySQL |
| 80 | HTTP | 3389 | RDP |
| 110 / 143 | POP3 / IMAP | 5060/5061 | SIP |
| 123 | NTP | 5432 | PostgreSQL |
| 137-139 | NetBIOS | 8080 / 8443 | HTTP/HTTPS alt |
| 161/162 | SNMP | 51820 | WireGuard |

---

## 19. Quick Tips

- **Exclude with `!(...)`**, not `!=`. `ip.addr != 1.1.1.1` doesn't behave as expected because the field appears twice per packet (src and dst).
- **Right-click → Apply as Filter** is the fastest way to build correct filter syntax.
- Add **filter buttons** (the `+` at the right of the filter bar) for filters you reuse.
- Use **Bookmarks** in the filter bar (the ribbon icon) to save filters.
- **Mark packets** (`Ctrl+M`) and export only marked packets to share a minimal capture.
- Always use a **ring buffer** for long captures to avoid filling your disk.
- Use **pcapng** over pcap: it supports comments, multiple interfaces, and name resolution blocks.
- **Time reference** (`Ctrl+T`) is great for measuring the time from a specific event.
- Check **Expert Info** (`Ctrl+Shift+E`) first when you're handed an unknown capture.
- Capture only what you're authorized to capture. Sniffing networks you don't own or administer can be illegal.

---

I can also turn this into a downloadable `.md` file or a printable PDF if you'd like.