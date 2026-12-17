from machine import Pin, SPI
from os import uname


class MFRC522:

  OK = 0
  NOTAGERR = 1
  ERR = 2

  REQIDL = 0x26
  REQALL = 0x52
  AUTHENT1A = 0x60
  AUTHENT1B = 0x61

  PICC_ANTICOLL = 0x93
  PICC_SElECTTAG = 0x93

  PCD_IDLE = 0x00
  PCD_AUTHENT = 0x0E
  PCD_RECEIVE = 0x08
  PCD_TRANSMIT = 0x04
  PCD_TRANSCEIVE = 0x0C
  PCD_RESETPHASE = 0x0F
  PCD_CALCCRC = 0x03

  CommandReg = 0x01
  ComIEnReg = 0x02
  DivIEnReg = 0x03
  ComIrqReg = 0x04
  DivIrqReg = 0x05
  ErrorReg = 0x06
  Status2Reg = 0x08
  FIFODataReg = 0x09
  FIFOLevelReg = 0x0A
  ControlReg = 0x0C
  BitFramingReg = 0x0D
  ModeReg = 0x11
  TxControlReg = 0x14
  TxAutoReg = 0x15
  CRCResultRegM = 0x21
  CRCResultRegL = 0x22
  TModeReg = 0x2A
  TPrescalerReg = 0x2B
  TReloadRegH = 0x2C
  TReloadRegL = 0x2D

  def __init__(self, spi_id=2, gpio_rst=22, gpio_cs=5, spi=None):
    self.rst = Pin(gpio_rst, Pin.OUT)
    self.rst.value(1)
    self.cs = Pin(gpio_cs, Pin.OUT)
    self.cs.value(1)

    if spi is not None:
      self.spi = spi
    else:
      board = uname().sysname
      if board == "esp32":
        self.spi = SPI(spi_id, baudrate=100000, polarity=0, phase=0)
      else:
        raise RuntimeError("Gunakan parameter spi=... untuk board ini.")

    self.init()

  def _wreg(self, reg, val):
    self.cs.value(0)
    self.spi.write(bytearray([(reg << 1) & 0x7E]))
    self.spi.write(bytearray([val]))
    self.cs.value(1)

  def _rreg(self, reg):
    self.cs.value(0)
    self.spi.write(bytearray([((reg << 1) & 0x7E) | 0x80]))
    val = self.spi.read(1)
    self.cs.value(1)
    return val[0]

  def _sflags(self, reg, mask):
    self._wreg(reg, self._rreg(reg) | mask)

  def _cflags(self, reg, mask):
    self._wreg(reg, self._rreg(reg) & (~mask))

  def init(self):
    self.rst.value(0)
    self.rst.value(1)
    self.reset()
    self._wreg(self.TModeReg, 0x8D)
    self._wreg(self.TPrescalerReg, 0x3E)
    self._wreg(self.TReloadRegL, 30)
    self._wreg(self.TReloadRegH, 0)
    self._wreg(self.TxAutoReg, 0x40)
    self._wreg(self.ModeReg, 0x3D)
    self.antenna_on()

  def reset(self):
    self._wreg(self.CommandReg, self.PCD_RESETPHASE)

  def antenna_on(self, on=True):
    if on and ~(self._rreg(self.TxControlReg) & 0x03):
      self._sflags(self.TxControlReg, 0x03)
    else:
      self._cflags(self.TxControlReg, 0x03)

  def _tocard(self, cmd, send):
    recv = []
    bits = 0
    irq_en = 0x00
    wait_irq = 0x00
    stat = self.ERR

    if cmd == self.PCD_AUTHENT:
      irq_en = 0x12
      wait_irq = 0x10
    elif cmd == self.PCD_TRANSCEIVE:
      irq_en = 0x77
      wait_irq = 0x30

    self._wreg(self.ComIEnReg, irq_en | 0x80)
    self._cflags(self.ComIrqReg, 0x80)
    self._sflags(self.FIFOLevelReg, 0x80)
    self._wreg(self.CommandReg, self.PCD_IDLE)

    for c in send:
      self._wreg(self.FIFODataReg, c)

    self._wreg(self.CommandReg, cmd)
    if cmd == self.PCD_TRANSCEIVE:
      self._sflags(self.BitFramingReg, 0x80)

    i = 2000
    while True:
      n = self._rreg(self.ComIrqReg)
      i -= 1
      if not ((i != 0) and not (n & 0x01) and not (n & wait_irq)):
        break

    self._cflags(self.BitFramingReg, 0x80)

    if i != 0:
      if (self._rreg(self.ErrorReg) & 0x1B) == 0x00:
        stat = self.OK
        if n & irq_en & 0x01:
          stat = self.NOTAGERR
        elif cmd == self.PCD_TRANSCEIVE:
          n = self._rreg(self.FIFOLevelReg)
          lbits = self._rreg(self.ControlReg) & 0x07
          if lbits != 0:
            bits = (n - 1) * 8 + lbits
          else:
            bits = n * 8
          if n == 0:
            n = 1
          if n > 16:
            n = 16
          for _ in range(n):
            recv.append(self._rreg(self.FIFODataReg))
      else:
        stat = self.ERR

    return stat, recv, bits

  def request(self, mode):
    self._wreg(self.BitFramingReg, 0x07)
    stat, recv, bits = self._tocard(self.PCD_TRANSCEIVE, [mode])
    if (stat != self.OK) or (bits != 0x10):
      stat = self.ERR
    return stat, bits

  def anticoll(self):
    ser_chk = 0
    ser_num = [self.PICC_ANTICOLL, 0x20]
    self._wreg(self.BitFramingReg, 0x00)
    stat, recv, _ = self._tocard(self.PCD_TRANSCEIVE, ser_num)
    if stat == self.OK:
      if len(recv) == 5:
        for i in range(4):
          ser_chk = ser_chk ^ recv[i]
        if ser_chk != recv[4]:
          stat = self.ERR
      else:
        stat = self.ERR
    return stat, recv 